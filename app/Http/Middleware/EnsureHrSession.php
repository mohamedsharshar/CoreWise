<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureHrSession
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('hr.login');
        }

        $user = Auth::user();

        // HR pages are for HR users only. Admin users have their own dashboard/routes.
        if ($user->hasRole(['admin', 'super-admin'])) {
            return redirect()->route('dashboard.admin');
        }

        if (! $user->hasRole('hr')) {
            abort(403, 'This page is available to HR users only.');
        }

        $request->session()->forget(['is_admin_session', 'is_employee_session']);
        $request->session()->put('is_hr_session', true);

        return $next($request);
    }
}
