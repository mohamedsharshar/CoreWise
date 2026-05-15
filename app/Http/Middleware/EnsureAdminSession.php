<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminSession
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        if (! auth()->user()->hasRole(['admin', 'super-admin'])) {
            abort(403, 'This page is available to admin users only.');
        }

        $request->session()->forget(['is_hr_session', 'is_employee_session']);
        $request->session()->put('is_admin_session', true);

        return $next($request);
    }
}
