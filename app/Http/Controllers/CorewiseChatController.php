<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CorewiseChatController extends Controller
{
    /**
     * Proxy incoming chat requests from the website to the configured n8n webhook.
     *
     * Expects optional header `X-CHAT-KEY` if `N8N_INTEGRATION_KEY` is set in .env.
     */
    public function sendMessage(Request $request)
    {
        $n8nUrl = rtrim((string) config('n8n.corewise_chat_webhook_url'), '/');
        $apiKey = config('n8n.integration_key');

        if (!$n8nUrl) {
            return response()->json(['error' => 'N8N CoreWise webhook URL not configured. Set N8N_COREWISE_CHAT_WEBHOOK_URL in .env'], 500);
        }

        if ($apiKey) {
            $provided = $request->header('X-CHAT-KEY') ?? $request->input('key');
            if (!$provided || $provided !== $apiKey) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
        }

        try {
            $forwardResponse = Http::asJson()
                ->acceptJson()
                ->post($n8nUrl, $request->all());

            $payload = $forwardResponse->json();

            if (!is_array($payload)) {
                $payload = ['answer' => trim((string) $forwardResponse->body())];
            }

            if (!isset($payload['answer']) && isset($payload['output'])) {
                $payload['answer'] = $payload['output'];
            }

            if (!isset($payload['answer']) && isset($payload['text'])) {
                $payload['answer'] = $payload['text'];
            }

            if (!isset($payload['answer']) && isset($payload['message'])) {
                $payload['answer'] = $payload['message'];
            }

            return response()->json($payload, $forwardResponse->status());
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to contact n8n: '.$e->getMessage()], 500);
        }
    }
}
