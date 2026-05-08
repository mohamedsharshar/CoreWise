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
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Check if user has admin role
        if (!auth()->user()->hasRole('admin') && !auth()->user()->hasRole('super-admin')) {
            abort(403, 'غير مصرح لك بالوصول إلى لوحة تحكم المدير');
        }

        return $next($request);
    }
}
