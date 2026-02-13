<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CacheResponse
{
    /**
     * Cache durations in seconds.
     */
    protected array $durations = [
        'static'  => 86400,  // 24 hours for static assets
        'page'    => 3600,   // 1 hour for pages
        'api'     => 300,    // 5 minutes for API responses
    ];

    public function handle(Request $request, Closure $next, string $type = 'page'): Response
    {
        $response = $next($request);

        // Only cache GET/HEAD requests with successful responses
        if (!$request->isMethodCacheable() || !$response->isSuccessful()) {
            return $response;
        }

        // Don't cache authenticated user responses or AJAX requests
        if ($request->user() || $request->ajax()) {
            $response->headers->set('Cache-Control', 'private, no-cache, must-revalidate');
            return $response;
        }

        $maxAge = $this->durations[$type] ?? $this->durations['page'];

        // Add ETag for conditional responses
        $etag = md5($response->getContent());
        $response->headers->set('ETag', '"' . $etag . '"');

        // Check If-None-Match
        $requestEtag = $request->header('If-None-Match');
        if ($requestEtag && trim($requestEtag, '"') === $etag) {
            return response('', 304)->withHeaders([
                'ETag' => '"' . $etag . '"',
                'Cache-Control' => "public, max-age={$maxAge}",
            ]);
        }

        // Set cache headers
        $response->headers->set('Cache-Control', "public, max-age={$maxAge}");
        $response->headers->set('Vary', 'Accept-Encoding, Accept-Language');

        return $response;
    }
}
