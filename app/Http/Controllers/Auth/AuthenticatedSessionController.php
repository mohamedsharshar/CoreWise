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
        // Logout any existing session first
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        $request->authenticate();

        $request->session()->regenerate();

        // Check if user has HR role - redirect to HR login page
        $user = Auth::user();
        if ($user->hasRole('hr') || $user->hasRole('admin') || $user->hasRole('super-admin')) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            return redirect()->route('hr.login')->withErrors([
                'email' => 'حسابات HR والإدارة يجب أن تسجل الدخول من صفحة الإدارة الخاصة.'
            ]);
        }

        // Mark this as employee session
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
