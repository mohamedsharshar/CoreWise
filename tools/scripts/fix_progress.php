<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

foreach (\App\Models\Task::all() as $task) {
    $progress = $task->calculateDynamicProgress();
    $task->update(['progress' => $progress]);
    echo "Task ID {$task->id} progress updated to {$progress}%\n";
}
echo "All done.\n";
