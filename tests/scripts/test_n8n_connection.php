<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Get n8n webhook URL from config
$webhookUrl = config('n8n.webhook_url');

echo "Testing n8n connection...\n";
echo "Webhook URL: $webhookUrl\n\n";

// Test connection
$ch = curl_init($webhookUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "HTTP Code: $httpCode\n";

if ($error) {
    echo "❌ Error: $error\n";
    echo "\nPossible issues:\n";
    echo "1. ngrok is not running\n";
    echo "2. n8n workflow is not active\n";
    echo "3. Webhook URL is incorrect\n";
} else {
    echo "✅ Connection successful!\n";
    echo "Response: " . substr($response, 0, 200) . "...\n";
}
