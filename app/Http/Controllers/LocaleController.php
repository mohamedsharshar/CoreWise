<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LocaleController extends Controller
{
    public function switch(Request $request, $locale)
    {
        $availableLocales = config('app.available_locales', ['ar', 'en', 'fr']);
        
        if (in_array($locale, $availableLocales)) {
            Session::put('locale', $locale);
        }
        
        return redirect()->back();
    }
}
