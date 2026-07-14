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
        $request->merge(['email' => strtolower($request->email)]);

        $request->validate([
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
        ]);

        // Generate and send OTP
        $otp = Otp::generate($request->email, 'registration');
        Otp::sendEmail($request->email, $otp, 'registration');

        // Store email in session for next step
        session([
            'registration_email' => $request->email,
        ]);

        return redirect()->route('register.verify')
            ->with('success', 'تم إرسال كود التحقق إلى بريدك الإلكتروني');
    }

    /**
     * Show OTP verification page (Step 2)
     */
    public function showVerify(): View|RedirectResponse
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

        // OTP verified, proceed to company join code step
        return redirect()->route('register.join_code')
            ->with('success', 'تم التحقق بنجاح! أدخل كود الشركة الآن');
    }

    /**
     * Show Company Join Code Form (Step 3)
     */
    public function showJoinCodeForm(): View|RedirectResponse
    {
        $email = session('registration_email');

        if (! $email || ! $this->isEmailVerified($email)) {
            return redirect()->route('register')
                ->with('error', 'يرجى التحقق من بريدك الإلكتروني أولاً');
        }

        return view('auth.register-join-code', [
            'email' => $email,
        ]);
    }

    /**
     * Verify Company Join Code (Step 3)
     */
    public function verifyJoinCodeSubmit(Request $request): RedirectResponse
    {
        $email = session('registration_email');

        if (! $email || ! $this->isEmailVerified($email)) {
            return redirect()->route('register')
                ->with('error', 'انتهت صلاحية التحقق. يرجى البدء من جديد');
        }

        $request->validate([
            'join_code' => ['required', 'string', 'max:20'],
        ]);

        $company = \App\Models\Company::verifyJoinCode($request->join_code);

        if (! $company || ! $company->is_active) {
            return back()->withErrors([
                'join_code' => 'كود الانضمام غير صحيح أو الشركة غير نشطة',
            ])->withInput();
        }

        session([
            'registration_join_code' => $request->join_code,
        ]);

        if (session('registration_is_social') && session('social_registration_pending')) {
            $pending = session('social_registration_pending');
            $name = $pending['name'] ?: $pending['nickname'] ?: \Illuminate\Support\Str::before($email, '@');
            
            // Limit name length to avoid db constraints
            $name = \Illuminate\Support\Str::limit($name, 50, '');

            try {
                $user = User::create([
                    'name' => $name,
                    'username' => $this->makeUniqueUsername($pending['nickname'], $email, $name),
                    'email' => $email,
                    'email_verified_at' => now(),
                    'password' => \Illuminate\Support\Facades\Hash::make(\Illuminate\Support\Str::random(40)),
                    'company_id' => $company->id,
                ]);

                $user->assignRole('employee');

                \App\Models\SocialAccount::create([
                    'user_id' => $user->id,
                    'provider' => $pending['provider'],
                    'provider_user_id' => $pending['provider_user_id'],
                    'email' => $email,
                    'name' => $pending['name'],
                    'nickname' => $pending['nickname'],
                    'avatar' => $pending['avatar'],
                ]);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Social registration failed: ' . $e->getMessage());
                return back()->with('error', 'حدث خطأ أثناء إنشاء الحساب. يرجى المحاولة مرة أخرى.');
            }

            $company->updateEmployeeCount();
            event(new \Illuminate\Auth\Events\Registered($user));
            \Illuminate\Support\Facades\Auth::login($user);

            session()->forget(['registration_email', 'registration_join_code', 'registration_is_social', 'social_registration_pending']);
            session()->forget(['is_admin_session', 'is_hr_session']);
            session()->put('is_employee_session', true);

            return redirect()->route('home')->with('success', 'تم إنشاء حسابك بنجاح! مرحباً بك في '.$company->name);
        }

        return redirect()->route('register.complete');
    }

    /**
     * Show complete registration form (Step 3)
     */
    public function showComplete(): View|RedirectResponse
    {
        $email = session('registration_email');

        if (! $email || ! $this->isEmailVerified($email)) {
            return redirect()->route('register')
                ->with('error', 'يرجى التحقق من بريدك الإلكتروني أولاً');
        }

        $joinCode = session('registration_join_code');
        if (! $joinCode) {
            return redirect()->route('register.join_code')
                ->with('error', 'يرجى إدخال كود الشركة أولاً');
        }

        $company = \App\Models\Company::verifyJoinCode($joinCode);
        if (! $company || ! $company->is_active) {
            session()->forget('registration_join_code');
            return redirect()->route('register.join_code')
                ->with('error', 'كود الانضمام غير صحيح أو الشركة غير نشطة');
        }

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

        // Verify OTP is still valid
        if (! $email || ! $this->isEmailVerified($email)) {
            return redirect()->route('register')
                ->with('error', 'انتهت صلاحية التحقق. يرجى البدء من جديد');
        }

        $joinCode = session('registration_join_code');
        if (! $joinCode) {
            return redirect()->route('register.join_code')
                ->with('error', 'يرجى إدخال كود الشركة أولاً');
        }

        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:'.User::class],
            'password' => ['required', Rules\Password::defaults()->min(8)],
        ]);

        // Verify join code
        $company = \App\Models\Company::verifyJoinCode($joinCode);

        if (! $company || ! $company->is_active) {
            session()->forget('registration_join_code');
            return redirect()->route('register.join_code')
                ->with('error', 'كود الانضمام غير صحيح أو الشركة غير نشطة');
        }

        $user = User::create([
            'name' => $request->first_name.' '.$request->last_name,
            'username' => $request->username,
            'email' => $email,
            'password' => Hash::make($request->password),
            'company_id' => $company->id,
        ]);

        // Assign employee role
        $user->assignRole('employee');

        // Check if social registration and create social account
        if (session('registration_is_social') && session('social_registration_pending')) {
            $pending = session('social_registration_pending');
            \App\Models\SocialAccount::create([
                'user_id' => $user->id,
                'provider' => $pending['provider'],
                'provider_user_id' => $pending['provider_user_id'],
                'email' => $email,
                'name' => $pending['name'],
                'nickname' => $pending['nickname'],
                'avatar' => $pending['avatar'],
            ]);
        }

        // Update company employee count
        $company->updateEmployeeCount();

        event(new Registered($user));

        Auth::login($user);

        // Clear session
        session()->forget(['registration_email', 'registration_join_code', 'registration_is_social', 'social_registration_pending']);

        // Set employee session
        session()->forget(['is_admin_session', 'is_hr_session']);
        session()->put('is_employee_session', true);

        return redirect(route('home'))->with('success', 'تم إنشاء حسابك بنجاح! مرحباً بك في '.$company->name);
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

    /**
     * Check if email is verified (either via OTP or Social)
     */
    private function isEmailVerified($email): bool
    {
        // For both Google Auth and Manual Registration, the user requires OTP verification
        return \App\Models\Otp::isValid($email, 'registration');
    }

    private function makeUniqueUsername(?string $nickname, string $email, ?string $name): string
    {
        $candidate = $nickname ?: \Illuminate\Support\Str::before($email, '@') ?: $name ?: 'user';
        $base = \Illuminate\Support\Str::of($candidate)
            ->lower()
            ->replaceMatches('/[^a-z0-9_]+/', '_')
            ->trim('_')
            ->limit(40, '')
            ->value();

        if ($base === '') {
            $base = 'user';
        }

        $username = $base;
        $counter = 1;

        while (User::where('username', $username)->exists()) {
            $username = $base.'_'.$counter;
            $counter++;
        }

        return $username;
    }
}
