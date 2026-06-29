<?php 
require 'vendor/autoload.php'; 
$app = require_once 'bootstrap/app.php'; 
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class); 
$kernel->bootstrap(); 
echo App\Models\User::count() . ' users total. ';
foreach (App\Models\User::all() as $u) {
    echo $u->id . ' (company: ' . $u->company_id . ', roles: ' . $u->roles->pluck('name')->join(', ') . ') ';
}
