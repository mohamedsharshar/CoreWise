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
            session([
                'registration_email' => $email,
                'registration_is_social' => true,
                'social_registration_pending' => [
                    'provider' => $provider,
                    'provider_user_id' => $providerUserId,
                    'name' => $socialUser->getName(),
                    'nickname' => $socialUser->getNickname(),
                    'avatar' => $socialUser->getAvatar(),
                ]
            ]);

            // Generate and send OTP
            $otp = \App\Models\Otp::generate($email, 'registration');
            \App\Models\Otp::sendEmail($email, $otp, 'registration');

            return redirect()->route('register.verify')->with('success', 'تم إرسال كود التحقق إلى بريدك الإلكتروني');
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
