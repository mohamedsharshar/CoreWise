<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CurrencyController extends Controller
{
    /**
     * Switch the currency/country and redirect back.
     */
    public function switch($country)
    {
        $countryToCurrency = [
            'egypt' => 'EGP',
            'saudi' => 'SAR',
            'uae' => 'AED',
            'kuwait' => 'KWD', // Assuming Paymob test mode supports these or we map them.
            'jordan' => 'JOD',
            'iraq' => 'IQD',
            'mena' => 'USD',
        ];

        // Default to EGP if invalid country
        $currency = $countryToCurrency[$country] ?? 'EGP';

        Session::put('currency', $currency);
        Session::put('country', $country);

        return redirect()->back();
    }
}
