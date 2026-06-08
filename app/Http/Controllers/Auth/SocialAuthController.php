<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\SocialAccount;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    private const PROVIDERS = ['google', 'github'];

    public function redirect(string $provider): RedirectResponse
    {
        $this->ensureSupportedProvider($provider);

        session()->forget([
            'social_registration_company_id',
            'social_registration_join_code',
        ]);
        session()->put('social_auth_intent', 'login');

        return Socialite::driver($provider)->redirect();
    }

    public function redirectForRegistration(Request $request, string $provider): RedirectResponse
    {
        $this->ensureSupportedProvider($provider);

        $request->validate([
            'join_code' => ['required', 'string', 'size:8'],
        ]);

        $company = Company::verifyJoinCode($request->join_code);

        if (! $company) {
            return back()->withErrors([
                'join_code' => 'كود الانضمام غير صحيح أو غير نشط',
            ])->withInput();
        }

        session([
            'social_auth_intent' => 'register',
            'social_registration_company_id' => $company->id,
            'social_registration_join_code' => $request->join_code,
        ]);

        return Socialite::driver($provider)->redirect();
    }

    public function callback(Request $request, string $provider): RedirectResponse
    {
        $this->ensureSupportedProvider($provider);

        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (\Throwable) {
            return redirect()->route('login')
                ->with('error', 'تعذر تسجيل الدخول باستخدام '.$this->providerLabel($provider).'. يرجى المحاولة مرة أخرى.');
        }

        $providerUserId = (string) $socialUser->getId();
        $email = strtolower((string) $socialUser->getEmail());

        if ($email === '') {
            return redirect()->route('login')
                ->with('error', $this->providerLabel($provider).' لم يرجع بريد إلكتروني صالح للحساب.');
        }

        $socialAccount = SocialAccount::with('user')
            ->where('provider', $provider)
            ->where('provider_user_id', $providerUserId)
            ->first();

        if ($socialAccount) {
            $this->syncSocialAccount($socialAccount, $socialUser, $email);
            $this->clearSocialRegistrationSession();

            return $this->loginAndRedirect($request, $socialAccount->user);
        }

        $user = User::where('email', $email)->first();

        if (! $user) {
            $company = $this->registrationCompany();

            if (! $company) {
                $this->clearSocialRegistrationSession();

                return redirect()->route('register')
                    ->with('error', 'لإنشاء حساب باستخدام '.$this->providerLabel($provider).' يجب إدخال كود الشركة أولا.');
            }

            $user = User::create([
                'name' => $socialUser->getName() ?: $socialUser->getNickname() ?: Str::before($email, '@'),
                'username' => $this->makeUniqueUsername($socialUser->getNickname(), $email, $socialUser->getName()),
                'email' => $email,
                'email_verified_at' => now(),
                'password' => Hash::make(Str::random(40)),
                'company_id' => $company->id,
            ]);

            $user->assignRole('employee');
            $company->updateEmployeeCount();

            event(new Registered($user));
        }

        SocialAccount::updateOrCreate([
            'user_id' => $user->id,
            'provider' => $provider,
        ], [
            'user_id' => $user->id,
            'provider' => $provider,
            'provider_user_id' => $providerUserId,
            'email' => $email,
            'name' => $socialUser->getName(),
            'nickname' => $socialUser->getNickname(),
            'avatar' => $socialUser->getAvatar(),
        ]);

        $this->clearSocialRegistrationSession();

        return $this->loginAndRedirect($request, $user);
    }

    private function loginAndRedirect(Request $request, User $user): RedirectResponse
    {
        Auth::login($user);
        $request->session()->regenerate();

        if ($user->hasRole(['admin', 'super-admin'])) {
            $request->session()->forget(['is_hr_session', 'is_employee_session']);
            $request->session()->put('is_admin_session', true);

            return redirect()->route('home')->with('success', 'تم تسجيل دخولك بنجاح');
        }

        if ($user->hasRole('hr')) {
            $request->session()->forget(['is_admin_session', 'is_employee_session']);
            $request->session()->put('is_hr_session', true);

            return redirect()->route('home')->with('success', 'تم تسجيل دخولك بنجاح');
        }

        if (! $user->hasRole('employee')) {
            $user->assignRole('employee');
        }

        $request->session()->forget(['is_admin_session', 'is_hr_session']);
        $request->session()->put('is_employee_session', true);

        return redirect()->route('home')->with('success', 'تم تسجيل دخولك بنجاح');
    }

    private function registrationCompany(): ?Company
    {
        if (session('social_auth_intent') !== 'register') {
            return null;
        }

        $companyId = session('social_registration_company_id');

        if (! $companyId) {
            return null;
        }

        return Company::query()
            ->whereKey($companyId)
            ->where('is_active', true)
            ->first();
    }

    private function makeUniqueUsername(?string $nickname, string $email, ?string $name): string
    {
        $candidate = $nickname ?: Str::before($email, '@') ?: $name ?: 'user';
        $base = Str::of($candidate)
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

    private function syncSocialAccount(SocialAccount $socialAccount, $socialUser, string $email): void
    {
        $socialAccount->update([
            'email' => $email,
            'name' => $socialUser->getName(),
            'nickname' => $socialUser->getNickname(),
            'avatar' => $socialUser->getAvatar(),
        ]);
    }

    private function clearSocialRegistrationSession(): void
    {
        session()->forget([
            'social_auth_intent',
            'social_registration_company_id',
            'social_registration_join_code',
        ]);
    }

    private function ensureSupportedProvider(string $provider): void
    {
        abort_unless(in_array($provider, self::PROVIDERS, true), 404);
    }

    private function providerLabel(string $provider): string
    {
        return match ($provider) {
            'google' => 'Google',
            'github' => 'GitHub',
            default => $provider,
        };
    }
}
