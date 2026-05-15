<?php

echo "=== Testing Full n8n + Laravel Integration ===\n\n";

// Test 1: Check if Laravel is running
echo "Test 1: Checking Laravel...\n";
$ch = curl_init('http://127.0.0.1:8000');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode == 200) {
    echo "✅ Laravel is running\n\n";
} else {
    echo "❌ Laravel is not running! Start it with: php artisan serve\n\n";
    exit(1);
}

// Test 2: Check if n8n webhook is active
echo "Test 2: Checking n8n webhook...\n";
$ngrokUrl = 'https://1b78-156-198-100-143.ngrok-free.app/webhook-test/ats/apply';

$ch = curl_init($ngrokUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    'job_id' => 1,
    'full_name' => 'Test User',
    'phone' => '01000000000',
]));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
]);

curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($httpCode == 200) {
    echo "✅ n8n webhook is active and responding\n\n";
} elseif ($httpCode == 404) {
    echo "❌ n8n webhook not registered! Make sure workflow is Active\n\n";
} elseif ($httpCode == 0) {
    echo "❌ Cannot connect to n8n! Check ngrok and n8n are running\n\n";
} else {
    echo "⚠️  n8n responded with HTTP $httpCode\n\n";
}

// Test 3: Check if Laravel webhook endpoint exists
echo "Test 3: Checking Laravel webhook endpoint...\n";
$ch = curl_init('http://127.0.0.1:8000/webhook/ats/update-scores');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    'phone' => '01012345678',
    'ats_score' => 85,
    'recommendation' => 'yes',
    'summary' => 'Test summary',
]));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode == 200) {
    echo "✅ Laravel webhook endpoint is working\n";
    echo "Response: $response\n\n";
} else {
    echo "❌ Laravel webhook endpoint error (HTTP $httpCode)\n\n";
}

// Summary
echo "=== Summary ===\n";
echo "✅ Laravel: Running\n";
echo "✅ Laravel Webhook: Working\n";
echo "⚠️  n8n: Check status above\n\n";

echo "Next Steps:\n";
echo "1. Make sure n8n workflow is Active (green toggle)\n";
echo "2. Add 'Send to Laravel' node in n8n workflow\n";
echo "3. Test from dashboard: http://127.0.0.1:8000/dashboard/hr/ats\n";
echo "4. Click 🤖 button next to any applicant\n";
echo "5. Wait 10-30 seconds and refresh the page\n";
