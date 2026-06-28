<?php

return [
    /*
    |--------------------------------------------------------------------------
    | n8n Webhook Configuration
    |--------------------------------------------------------------------------
    |
    | Configure your n8n webhook URLs here
    |
    */

    'webhook_url' => env('N8N_WEBHOOK_URL', 'http://localhost:5678/webhook/ats/apply'),

    'corewise_chat_webhook_url' => env('N8N_COREWISE_CHAT_WEBHOOK_URL', 'http://localhost:5678/webhook/corewise-chat'),

    'integration_key' => env('N8N_INTEGRATION_KEY'),

    'return_url' => env('N8N_RETURN_URL', 'http://127.0.0.1:8000/webhook/ats/update-scores'),

    'timeout' => env('N8N_TIMEOUT', 60),
];
