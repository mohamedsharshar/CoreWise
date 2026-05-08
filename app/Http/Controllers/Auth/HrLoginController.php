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
        // If already logged in as HR/Admin, redirect to the right dashboard
        if (Auth::check()) {
            $user = Auth::user();

            if ($user->hasRole('admin') || $user->hasRole('super-admin')) {
                return redirect()->route('dashboard.admin');
            }

            if ($user->hasRole('hr')) {
                return redirect()->route('dashboard.hr');
            }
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

            // Check if user has HR or admin role
            if ($user->hasRole('hr') || $user->hasRole('admin') || $user->hasRole('super-admin')) {
                $request->session()->regenerate();

                if ($user->hasRole(['admin', 'super-admin'])) {
                    $request->session()->forget(['is_hr_session', 'is_employee_session']);
                    $request->session()->put('is_admin_session', true);
                } else {
                    $request->session()->forget(['is_admin_session', 'is_employee_session']);
                    $request->session()->put('is_hr_session', true);
                }

                // Log the login attempt
                \Log::info('HR/Admin login successful', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]);

                // Redirect to the right dashboard based on role
                if ($user->hasRole('admin') || $user->hasRole('super-admin')) {
                    return redirect()->route('dashboard.admin');
                }

                return redirect()->route('dashboard.hr');
            }

            // User doesn't have HR/Admin role
            Auth::logout();

            \Log::warning('Unauthorized HR login attempt', [
                'email' => $request->email,
                'ip' => $request->ip(),
            ]);

            throw ValidationException::withMessages([
                'email' => 'هذا الحساب غير مصرح له بالدخول من هنا. استخدم صفحة تسجيل الدخول العادية.',
            ]);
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

        return redirect()->route('hr.login');
    }
}
