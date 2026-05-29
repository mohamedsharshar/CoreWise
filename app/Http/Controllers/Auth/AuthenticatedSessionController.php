<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        // Smart redirect based on role
        if ($user->hasRole(['admin', 'super-admin'])) {
            $request->session()->forget(['is_hr_session', 'is_employee_session']);
            $request->session()->put('is_admin_session', true);

            return redirect()->intended(route('dashboard.admin'))->with('success', 'مرحباً بعودتك! تم تسجيل دخولك بنجاح');
        }

        if ($user->hasRole('hr')) {
            $request->session()->forget(['is_admin_session', 'is_employee_session']);
            $request->session()->put('is_hr_session', true);

            return redirect()->intended(route('dashboard.hr'))->with('success', 'مرحباً بعودتك! تم تسجيل دخولك بنجاح');
        }

        // Employee — ensure role is assigned
        if (! $user->hasRole('employee')) {
            $user->assignRole('employee');
        }

        $request->session()->forget(['is_admin_session', 'is_hr_session']);
        $request->session()->put('is_employee_session', true);

        return redirect()->intended(route('dashboard'))->with('success', 'مرحباً بعودتك! تم تسجيل دخولك بنجاح');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
