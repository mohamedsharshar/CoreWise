<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\HrLoginRequest;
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
    public function login(HrLoginRequest $request)
    {
        // Attempt to log in
        if (Auth::attempt($request->only('email', 'password'), $request->filled('remember'))) {
            $user = Auth::user();
            $request->session()->regenerate();

            // Smart redirect based on role
            if ($user->hasRole(['admin', 'super-admin'])) {
                $request->session()->forget(['is_hr_session', 'is_employee_session']);
                $request->session()->put('is_admin_session', true);

                return redirect()->route('home');
            }

            if ($user->hasRole('hr')) {
                $request->session()->forget(['is_admin_session', 'is_employee_session']);
                $request->session()->put('is_hr_session', true);

                return redirect()->route('home');
            }

            // Regular employee logging in from HR portal — send to employee dashboard
            if (! $user->hasRole('employee')) {
                $user->assignRole('employee');
            }
            $request->session()->forget(['is_admin_session', 'is_hr_session']);
            $request->session()->put('is_employee_session', true);

            return redirect()->route('home');
        }

        throw ValidationException::withMessages([
            'email' => __('auth.failed'),
        ]);
    }

    /**
     * Log out HR/Admin
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
