<?php 
require __DIR__.'/vendor/autoload.php'; 
require __DIR__.'/bootstrap/app.php'; 
$app = app(); 
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap(); 
$user = App\Models\User::find(5); // Assuming 5 is a Line Manager
Auth::login($user);
$request = Illuminate\Http\Request::create('/dashboard/team/attendance', 'GET'); 
$response = app()->handle($request); 
echo "Attendance Route: " . $response->getStatusCode() . "\n";
$request2 = Illuminate\Http\Request::create('/dashboard/team/leaves', 'GET'); 
$response2 = app()->handle($request2); 
echo "Leaves Route: " . $response2->getStatusCode() . "\n";
