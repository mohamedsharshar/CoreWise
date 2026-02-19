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

    'webhook_url' => env('N8N_WEBHOOK_URL', 'https://1b78-156-198-100-143.ngrok-free.app/webhook-test/ats/apply'),
    
    'return_url' => env('N8N_RETURN_URL', 'http://127.0.0.1:8000/webhook/ats/update-scores'),
    
    'timeout' => env('N8N_TIMEOUT', 30),
];
