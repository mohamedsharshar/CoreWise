<?php 
require __DIR__.'/vendor/autoload.php'; 
require __DIR__.'/bootstrap/app.php'; 
$app = app(); 
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap(); 
$user = App\Models\User::find(1); 
Auth::login($user);
$request = Illuminate\Http\Request::create('/dashboard/admin/payroll/calculate', 'GET'); 
$response = app()->handle($request); 
echo $response->getStatusCode() . "\n";
if ($response->getStatusCode() == 302) {
    echo $response->headers->get('Location') . "\n";
} else {
    echo substr($response->getContent(), 0, 500);
}
