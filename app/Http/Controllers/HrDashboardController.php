<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HrDashboardController extends Controller
{
    /**
     * Display the HR dashboard
     */
    public function index()
    {
        return view('hr.dashboard');
    }
}
