<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');

        // Global middleware – applied to every request
        $middleware->append([
            \App\Http\Middleware\SecurityHeaders::class,
            \App\Http\Middleware\SanitizeInput::class,
        ]);

        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,
        ]);

        // Replace default VerifyCsrfToken with custom one
        $middleware->validateCsrfTokens(except: [
            'webhook/*',
            'webhook-test/*',
            'stripe/*',
        ]);

        $middleware->redirectUsersTo(function () {
            $user = \Illuminate\Support\Facades\Auth::user();
            if ($user?->hasRole(['admin', 'super-admin'])) {
                return route('dashboard.admin');
            }
            if ($user?->hasRole('hr')) {
                return route('dashboard.hr');
            }

            return route('dashboard');
        });

        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
            'hr' => \App\Http\Middleware\CheckHrRole::class,
            'admin' => \App\Http\Middleware\CheckAdminRole::class,
            'ensure.hr' => \App\Http\Middleware\EnsureUserIsHR::class,
            'hr.session' => \App\Http\Middleware\EnsureHrSession::class,
            'admin.session' => \App\Http\Middleware\EnsureAdminSession::class,
            'employee.session' => \App\Http\Middleware\EnsureEmployeeSession::class,
            'monitor.uploads' => \App\Http\Middleware\MonitorFileUploads::class,
            'block.admin.employee-tools' => \App\Http\Middleware\BlockAdminFromEmployeeTools::class,
            'feature' => \App\Http\Middleware\CheckPlanFeature::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Illuminate\Session\TokenMismatchException $e, \Illuminate\Http\Request $request) {
            \Log::warning('CSRF Token Mismatch for URL: ' . $request->url());
            return redirect()->route('login')->with('error', 'انتهت الجلسة، يرجى تسجيل الدخول مجدداً.');
        });
    })->create();
