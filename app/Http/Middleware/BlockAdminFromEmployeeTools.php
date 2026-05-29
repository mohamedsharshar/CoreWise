<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class BlockAdminFromEmployeeTools
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        if ($user?->hasRole(['admin', 'super-admin'])) {
            abort(403, 'هذه الأدوات مخصصة للموظفين فقط.');
        }

        return $next($request);
    }
}
