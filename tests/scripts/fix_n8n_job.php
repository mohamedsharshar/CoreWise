<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Insert job_id = 1 in my_n8n database
DB::connection('mysql')->statement("
    INSERT INTO my_n8n.jobs (id, title, description, requirements, created_at) 
    VALUES (1, 'Software Engineer', 'Looking for talented developer', 'PHP, Laravel', NOW())
    ON DUPLICATE KEY UPDATE title = 'Software Engineer'
");

echo "✅ Job ID 1 added to my_n8n.jobs table\n";
