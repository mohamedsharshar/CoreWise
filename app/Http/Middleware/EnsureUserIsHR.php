<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsHR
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
            \Log::warning('Unauthorized access attempt to HR area', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
            ]);

            abort(403, 'هذه الصفحة مخصصة لموظفي HR فقط.');
        }

        return $next($request);
    }
}
