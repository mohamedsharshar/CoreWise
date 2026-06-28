<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle($request = Illuminate\Http\Request::capture());
$req = Illuminate\Http\Request::create('/dashboard/admin/payroll/calculate-local', 'POST', ['period' => '2026-06']);
$user = App\Models\User::where('company_id', 1)->first();
Auth::login($user);
$req->setUserResolver(function() use ($user) { return $user; });
app()->instance('request', $req);
$controller = app(App\Http\Controllers\PayrollController::class);
try {
    $resp = $controller->processCalculation($req);
    echo get_class($resp);
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
