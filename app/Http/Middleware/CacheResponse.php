<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CacheResponse
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only cache GET requests
        if ($request->isMethod('GET') && $response->isSuccessful()) {
            $response->header('Cache-Control', 'public, max-age=3600');
        }

        return $response;
    }
}
