<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckHrRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Admin has all HR permissions — allow access
        if ($user->hasRole(['admin', 'super-admin'])) {
            return $next($request);
        }

        if (! $user->hasRole('hr')) {
            abort(403, 'هذه الصفحة مخصصة لموظفي HR فقط.');
        }

        return $next($request);
    }
}
