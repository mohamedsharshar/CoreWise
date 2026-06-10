<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    // Regular User Registration with OTP - Step 1: Enter Email
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register/send-otp', [RegisteredUserController::class, 'sendOtp'])
        ->middleware('throttle:3,1')
        ->name('register.send-otp');

    // Registration with OTP - Step 2: Verify OTP
    Route::get('register/verify', [RegisteredUserController::class, 'showVerify'])
        ->name('register.verify');

    Route::post('register/verify', [RegisteredUserController::class, 'verifyOtp'])
        ->name('register.verify.submit');

    Route::post('register/resend-otp', [RegisteredUserController::class, 'resendOtp'])
        ->middleware('throttle:3,1')
        ->name('register.resend-otp');

    // Registration with OTP - Step 3: Company Join Code
    Route::get('register/join-code', [RegisteredUserController::class, 'showJoinCodeForm'])
        ->name('register.join_code');

    Route::post('register/join-code', [RegisteredUserController::class, 'verifyJoinCodeSubmit'])
        ->name('register.join_code.submit');

    // Registration with OTP - Step 3: Complete Registration
    Route::get('register/complete', [RegisteredUserController::class, 'showComplete'])
        ->name('register.complete');

    Route::post('register/complete', [RegisteredUserController::class, 'store'])
        ->name('register.store');


    // Regular User Login
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('auth/{provider}/redirect', [SocialAuthController::class, 'redirect'])
        ->whereIn('provider', ['google', 'github'])
        ->name('social.redirect');

    Route::get('auth/{provider}/callback', [SocialAuthController::class, 'callback'])
        ->whereIn('provider', ['google', 'github'])
        ->name('social.callback');

    // HR & Admin Login (Hidden URL)
    Route::get('secure-admin-portal-2026-corewise', [\App\Http\Controllers\Auth\HrLoginController::class, 'showLoginForm'])
        ->name('hr.login');

    Route::post('secure-admin-portal-2026-corewise', [\App\Http\Controllers\Auth\HrLoginController::class, 'login'])
        ->name('hr.login.submit');

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');

    // HR/Admin Logout
    Route::post('hr-logout', [\App\Http\Controllers\Auth\HrLoginController::class, 'logout'])
        ->name('hr.logout');
});
