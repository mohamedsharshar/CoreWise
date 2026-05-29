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
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Admin has all HR permissions — allow access
        if ($user->hasRole(['admin', 'super-admin'])) {
            $request->session()->forget(['is_hr_session', 'is_employee_session']);
            $request->session()->put('is_admin_session', true);

            return $next($request);
        }

        if (! $user->hasRole('hr')) {
            abort(403, 'هذه الصفحة مخصصة لموظفي HR فقط.');
        }

        $request->session()->forget(['is_admin_session', 'is_employee_session']);
        $request->session()->put('is_hr_session', true);

        return $next($request);
    }
}
