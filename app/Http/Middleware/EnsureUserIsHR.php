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
        if (!auth()->check()) {
            return redirect()->route('hr.login');
        }

        $user = auth()->user();

        // Check if user has HR, admin, or super-admin role
        if (!$user->hasRole('hr') && !$user->hasRole('admin') && !$user->hasRole('super-admin')) {
            \Log::warning('Unauthorized access attempt to HR area', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
            ]);

            auth()->logout();
            
            return redirect()->route('hr.login')
                ->with('error', 'غير مصرح لك بالوصول لهذه الصفحة');
        }

        return $next($request);
    }
}
