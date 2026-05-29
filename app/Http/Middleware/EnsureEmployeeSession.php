<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureEmployeeSession
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Admin/HR should not access employee-only pages — redirect them to their respective dashboards
        if ($user->hasRole(['admin', 'super-admin'])) {
            return redirect()->route('dashboard.admin');
        }

        if ($user->hasRole('hr')) {
            return redirect()->route('dashboard.hr');
        }

        $request->session()->forget(['is_admin_session', 'is_hr_session']);
        $request->session()->put('is_employee_session', true);

        return $next($request);
    }
}
