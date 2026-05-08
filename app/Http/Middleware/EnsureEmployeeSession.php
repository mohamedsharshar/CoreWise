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
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // If user has HR/Admin role, they should not access employee dashboard
        if ($user->hasRole('admin') || $user->hasRole('super-admin')) {
            return redirect()->route('dashboard.admin');
        }

        if ($user->hasRole('hr')) {
            return redirect()->route('dashboard.hr');
        }

        // Ensure this is an employee session
        if (!$request->session()->has('is_employee_session')) {
            $request->session()->put('is_employee_session', true);
        }

        return $next($request);
    }
}
