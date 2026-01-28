<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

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
        
        // Check if locale is in URL
        if ($request->has('locale') && in_array($request->locale, $availableLocales)) {
            $locale = $request->locale;
            Session::put('locale', $locale);
        } 
        // Check session
        elseif (Session::has('locale')) {
            $locale = Session::get('locale');
        } 
        // Default to Arabic
        else {
            $locale = config('app.locale', 'ar');
        }
        
        App::setLocale($locale);
        
        return $next($request);
    }
}
