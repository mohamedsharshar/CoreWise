<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class HrLoginController extends Controller
{
    /**
     * Show HR/Admin login form
     */
    public function showLoginForm()
    {
        // If already logged in, keep them on the public home page.
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('auth.hr-login');
    }

    /**
     * Handle HR/Admin login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Attempt to log in
        if (Auth::attempt($request->only('email', 'password'), $request->filled('remember'))) {
            $user = Auth::user();
            $request->session()->regenerate();

            // Log the login attempt
            \Log::info('HR/Admin login successful', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            // Smart redirect based on role
            if ($user->hasRole(['admin', 'super-admin'])) {
                $request->session()->forget(['is_hr_session', 'is_employee_session']);
                $request->session()->put('is_admin_session', true);

                return redirect()->route('dashboard.admin');
            }

            if ($user->hasRole('hr')) {
                $request->session()->forget(['is_admin_session', 'is_employee_session']);
                $request->session()->put('is_hr_session', true);

                return redirect()->route('dashboard.hr');
            }

            // Regular employee logging in from HR portal — send to employee dashboard
            if (! $user->hasRole('employee')) {
                $user->assignRole('employee');
            }
            $request->session()->forget(['is_admin_session', 'is_hr_session']);
            $request->session()->put('is_employee_session', true);

            return redirect()->route('home');
        }

        // Login failed
        \Log::warning('Failed HR login attempt', [
            'email' => $request->email,
            'ip' => $request->ip(),
        ]);

        throw ValidationException::withMessages([
            'email' => 'بيانات الاعتماد غير صحيحة.',
        ]);
    }

    /**
     * Log out HR/Admin
     */
    public function logout(Request $request)
    {
        $user = Auth::user();

        \Log::info('HR/Admin logout', [
            'user_id' => $user->id,
            'email' => $user->email,
        ]);

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
