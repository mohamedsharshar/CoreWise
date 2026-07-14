<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WorkLocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return view('work-locations.index');
    }
}
