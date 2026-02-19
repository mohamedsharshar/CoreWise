<?php

// Test webhook endpoint
$webhookUrl = 'http://127.0.0.1:8000/webhook/ats/apply';

$testData = [
    'name' => 'سارة أحمد',
    'email' => 'sara.ahmed@example.com',
    'phone' => '01098765432',
    'position' => 'Business Analyst',
    'company_id' => 1,
    'cover_letter' => 'أنا مهتمة بالانضمام إلى فريقكم',
];

$ch = curl_init($webhookUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($testData));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json',
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: $httpCode\n";
echo "Response: $response\n";

if ($httpCode === 201) {
    echo "\n✅ تم إرسال البيانات بنجاح!\n";
} else {
    echo "\n❌ فشل إرسال البيانات\n";
}
