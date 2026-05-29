<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Send OTP to email (Step 1)
     */
    public function sendOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'join_code' => ['required', 'string', 'size:8'],
        ]);

        // Verify join code
        $company = \App\Models\Company::verifyJoinCode($request->join_code);

        if (! $company) {
            return back()->withErrors([
                'join_code' => 'كود الانضمام غير صحيح أو غير نشط',
            ])->withInput();
        }

        // Generate and send OTP
        $otp = Otp::generate($request->email, 'registration');
        Otp::sendEmail($request->email, $otp, 'registration');

        // Store email and company in session for next step
        session([
            'registration_email' => $request->email,
            'registration_company_id' => $company->id,
            'registration_join_code' => $request->join_code,
        ]);

        return redirect()->route('register.verify')
            ->with('success', 'تم إرسال كود التحقق إلى بريدك الإلكتروني');
    }

    /**
     * Show OTP verification page (Step 2)
     */
    public function showVerify(): View
    {
        if (! session('registration_email')) {
            return redirect()->route('register');
        }

        return view('auth.verify-otp');
    }

    /**
     * Verify OTP (Step 2)
     */
    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'string', 'size:6'],
        ]);

        $email = session('registration_email');

        if (! $email) {
            return redirect()->route('register')
                ->with('error', 'انتهت صلاحية الجلسة. يرجى المحاولة مرة أخرى');
        }

        // Verify OTP
        if (! Otp::verify($email, $request->otp, 'registration')) {
            return back()->with('error', 'كود التحقق غير صحيح أو منتهي الصلاحية');
        }

        // OTP verified, proceed to complete registration
        return redirect()->route('register.complete')
            ->with('success', 'تم التحقق بنجاح! أكمل بياناتك');
    }

    /**
     * Show complete registration form (Step 3)
     */
    public function showComplete(): View
    {
        $email = session('registration_email');
        $companyId = session('registration_company_id');

        if (! $email || ! $companyId || ! Otp::isValid($email, 'registration')) {
            return redirect()->route('register')
                ->with('error', 'يرجى التحقق من بريدك الإلكتروني أولاً');
        }

        $company = \App\Models\Company::find($companyId);

        return view('auth.complete-registration', [
            'email' => $email,
            'company' => $company,
        ]);
    }

    /**
     * Handle an incoming registration request (Step 3 - Final)
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $email = session('registration_email');
        $companyId = session('registration_company_id');

        // Verify OTP is still valid and company exists
        if (! $email || ! $companyId || ! Otp::isValid($email, 'registration')) {
            return redirect()->route('register')
                ->with('error', 'انتهت صلاحية التحقق. يرجى البدء من جديد');
        }

        $company = \App\Models\Company::find($companyId);

        if (! $company || ! $company->is_active) {
            return redirect()->route('register')
                ->with('error', 'الشركة غير نشطة. يرجى التواصل مع الإدارة');
        }

        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:'.User::class],
            'password' => ['required', Rules\Password::defaults()->min(8)],
        ]);

        $user = User::create([
            'name' => $request->first_name.' '.$request->last_name,
            'username' => $request->username,
            'email' => $email,
            'password' => Hash::make($request->password),
            'company_id' => $company->id,
        ]);

        // Assign employee role
        $user->assignRole('employee');

        // Update company employee count
        $company->updateEmployeeCount();

        event(new Registered($user));

        Auth::login($user);

        // Clear session
        session()->forget(['registration_email', 'registration_company_id', 'registration_join_code']);

        // Set employee session
        session()->forget(['is_admin_session', 'is_hr_session']);
        session()->put('is_employee_session', true);

        return redirect(route('dashboard'))->with('success', 'تم إنشاء حسابك بنجاح! مرحباً بك في '.$company->name);
    }

    /**
     * Resend OTP
     */
    public function resendOtp(Request $request): RedirectResponse
    {
        $email = session('registration_email');

        if (! $email) {
            return redirect()->route('register')
                ->with('error', 'انتهت صلاحية الجلسة');
        }

        // Generate and send new OTP
        $otp = Otp::generate($email, 'registration');
        Otp::sendEmail($email, $otp, 'registration');

        return back()->with('success', 'تم إعادة إرسال كود التحقق');
    }
}
