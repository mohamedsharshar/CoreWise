<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Get applicant #2
$applicant = App\Models\Applicant::find(2);

if (! $applicant || ! $applicant->resume_path) {
    exit("Applicant #2 not found or no resume\n");
}

$resumePath = storage_path('app/public/'.$applicant->resume_path);

if (! file_exists($resumePath)) {
    exit("Resume file not found: $resumePath\n");
}

echo "Sending applicant #2 to n8n...\n";
echo "Name: {$applicant->name}\n";
echo "Phone: {$applicant->phone}\n";
echo "Resume: {$applicant->resume_path}\n\n";

$webhookUrl = 'https://1b78-156-198-100-143.ngrok-free.app/webhook/ats/apply';

$ch = curl_init($webhookUrl);

// Prepare multipart form data
$postData = [
    'job_id' => 1,
    'full_name' => $applicant->name,
    'phone' => $applicant->phone,
    'resume' => new CURLFile($resumePath, mime_content_type($resumePath), basename($resumePath)),
];

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
curl_setopt($ch, CURLOPT_TIMEOUT, 60);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "HTTP Code: $httpCode\n";
if ($error) {
    echo "Error: $error\n";
}
echo "Response: $response\n";

if ($httpCode == 200) {
    echo "\n✅ Success! Wait 10-30 seconds for n8n to process and send results back.\n";
} else {
    echo "\n❌ Failed! Check n8n workflow is active.\n";
}
