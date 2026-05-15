<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class LocaleController extends Controller
{
    public function switch(Request $request, $locale)
    {
        $availableLocales = config('app.available_locales', ['ar', 'en', 'fr']);

        if (in_array($locale, $availableLocales)) {
            $cookie = Cookie::make('locale', $locale, 60 * 24 * 365, '/', null, false, false);

            $referer = $request->headers->get('referer');
            if ($referer) {
                return redirect()->back()->withCookie($cookie);
            }

            return redirect()->route('dashboard')->withCookie($cookie);
        }

        return redirect()->back();
    }
}
