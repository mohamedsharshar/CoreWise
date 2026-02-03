<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $availableLocales = config('app.available_locales', ['ar', 'en', 'fr']);

        // Check cookie first (persists across sessions and logout)
        if ($request->hasCookie('locale')) {
            $locale = $request->cookie('locale');
            if (in_array($locale, $availableLocales)) {
                App::setLocale($locale);
                
                // Keep session alive on every request
                $request->session()->put('last_activity', now());
                
                return $next($request);
            }
        }

        // Default to configured locale (Arabic)
        $locale = config('app.locale', 'ar');
        App::setLocale($locale);
        
        // Keep session alive on every request
        $request->session()->put('last_activity', now());

        return $next($request);
    }
}
