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
    public function message(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'chat_id' => ['nullable', 'string', 'max:120'],
        ]);

        $apiBaseUrl = rtrim((string) config('services.hr_genie_rag.url', 'http://localhost:5678/webhook/corewise-chat'), '/');
        $apiToken = (string) config('services.hr_genie_rag.token');
        $timeout = (int) config('services.hr_genie_rag.timeout', 45);

        if ($apiBaseUrl === '') {
            return response()->json([
                'success' => false,
                'message' => 'Chatbot service is not configured.',
            ], 503);
        }

        try {
            $http = Http::acceptJson()->timeout($timeout);

            if ($apiToken !== '') {
                $http = $http->withToken($apiToken);
            }

            /** @var Response $response */
            $response = $http->post($apiBaseUrl.'/chat', [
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
                    'message' => $errorMessage,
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
