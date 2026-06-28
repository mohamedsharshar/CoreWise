<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$users = App\Models\User::all();
foreach ($users as $user) {
    $folders = App\Models\DocumentFolder::where('user_id', $user->id)
        ->where('is_system', true)
        ->orderBy('id', 'asc')
        ->get();
        
    if ($folders->count() > 1) {
        $primaryFolder = $folders->first();
        
        foreach ($folders->skip(1) as $duplicateFolder) {
            // Move documents
            App\Models\Document::where('folder_id', $duplicateFolder->id)
                ->update(['folder_id' => $primaryFolder->id]);
            
            // Delete duplicate
            $duplicateFolder->delete();
        }
    }
}
echo "Cleanup complete.\n";
