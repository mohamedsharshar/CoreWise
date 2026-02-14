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
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('hr.login');
        }

        $user = Auth::user();

        // Check if user has HR role
        if (!$user->hasRole('hr') && !$user->hasRole('admin') && !$user->hasRole('super-admin')) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            return redirect()->route('login')->withErrors([
                'email' => 'ليس لديك صلاحية للوصول إلى هذه الصفحة.'
            ]);
        }

        // Ensure this is an HR session
        if (!$request->session()->has('is_hr_session')) {
            $request->session()->put('is_hr_session', true);
        }

        return $next($request);
    }
}
