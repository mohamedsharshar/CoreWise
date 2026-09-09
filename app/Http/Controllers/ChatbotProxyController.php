<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotProxyController extends Controller
{
    public function uploadTemp(Request $request): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:pdf', 'max:51200'],
        ]);

        $apiBaseUrl = rtrim((string) config('services.corewise_rag.url', 'http://localhost:5678/webhook/corewise-chat'), '/');
        $apiToken = (string) config('services.corewise_rag.token');
        $timeout = (int) config('services.corewise_rag.timeout', 180);

        if ($apiBaseUrl === '') {
            return response()->json(['success' => false, 'message' => 'Chatbot service is not configured.'], 503);
        }

        try {
            $httpUpload = Http::timeout($timeout);
            if ($apiToken !== '') {
                $httpUpload = $httpUpload->withToken($apiToken);
            }

            $file = $request->file('file');
            $uploadResponse = $httpUpload->attach(
                'file', file_get_contents($file->path()), $file->getClientOriginalName()
            )->post($apiBaseUrl.'/upload-pdf');

            if ($uploadResponse->failed()) {
                $responseData = $uploadResponse->json();
                $errorMessage = is_array($responseData) ? ($responseData['detail'] ?? 'فشل رفع الملف لخدمة الذكاء الاصطناعي.') : 'فشل رفع الملف لخدمة الذكاء الاصطناعي.';
                return response()->json(['success' => false, 'message' => $errorMessage], 502);
            }

            $uploadData = $uploadResponse->json();
            return response()->json([
                'success' => true,
                'summary' => $uploadData['summary'] ?? '',
                'filename' => $file->getClientOriginalName(),
            ]);
        } catch (\Throwable $e) {
            Log::error('Chatbot upload proxy exception', ['message' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Chatbot service is temporarily unavailable.'], 503);
        }
    }

    public function message(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'chat_id' => ['nullable', 'string', 'max:120'],
            'file'    => ['nullable', 'file', 'mimes:pdf', 'max:10240'], // 10MB max, PDF only
        ]);

        $apiBaseUrl = rtrim((string) config('services.corewise_rag.url', 'http://localhost:5678/webhook/corewise-chat'), '/');
        $apiToken = (string) config('services.corewise_rag.token');
        $timeout = (int) config('services.corewise_rag.timeout', 180);

        if ($apiBaseUrl === '') {
            return response()->json([
                'success' => false,
                'message' => 'Chatbot service is not configured.',
            ], 503);
        }

        try {
            $httpUpload = Http::timeout($timeout);
            $httpChat = Http::timeout($timeout);

            if ($apiToken !== '') {
                $httpUpload = $httpUpload->withToken($apiToken);
                $httpChat = $httpChat->withToken($apiToken);
            }

            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $uploadResponse = $httpUpload->attach(
                    'file', file_get_contents($file->path()), $file->getClientOriginalName()
                )->post($apiBaseUrl.'/upload-pdf');

                if ($uploadResponse->failed()) {
                    $responseData = $uploadResponse->json();
                    $errorMessage = is_array($responseData)
                        ? ($responseData['detail'] ?? 'فشل رفع الملف إلى خدمة الذكاء الاصطناعي.')
                        : 'فشل رفع الملف إلى خدمة الذكاء الاصطناعي.';

                    Log::warning('Chatbot upload request failed', [
                        'status' => $uploadResponse->status(),
                        'body' => $uploadResponse->body(),
                    ]);

                    return response()->json([
                        'success' => false,
                        'message' => is_string($errorMessage) ? $errorMessage : json_encode($errorMessage),
                    ], 502);
                }

                $uploadData = $uploadResponse->json();
                if (!empty($uploadData['summary'])) {
                    // Append the file summary to the user's prompt so FAISS can find it
                    $validated['message'] .= "\n\n(ملحوظة للذكاء الاصطناعي: المرفق تم تلخيصه كالتالي: " . $uploadData['summary'] . " \nاستخدم هذا الملخص للإجابة على طلبي إذا كان له صلة.)";
                }
            }

            $response = $httpChat->acceptJson()->post($apiBaseUrl.'/chat', [
                'message' => $validated['message'],
                'session_id' => $validated['chat_id'] ?? null,
                'user_id' => Auth::id(),
            ]);

            if ($response->failed()) {
                $responseData = $response->json();
                $errorMessage = is_array($responseData)
                    ? ($responseData['detail'] ?? $responseData['message'] ?? 'Upstream chatbot API failed.')
                    : 'Upstream chatbot API failed.';

                Log::warning('Chatbot upstream request failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => is_string($errorMessage) ? $errorMessage : json_encode($errorMessage),
                ], 502);
            }

            $payload = $response->json();

            return response()->json([
                'success' => true,
                'answer' => $payload['answer'] ?? '',
                'mode' => $payload['mode'] ?? 'unknown',
                'sources' => $payload['sources'] ?? [],
            ]);
        } catch (\Throwable $e) {
            Log::error('Chatbot proxy exception', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Chatbot service is temporarily unavailable.',
            ], 503);
        }
    }
}
