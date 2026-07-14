<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;

class Otp extends Model
{
    protected $fillable = [
        'email',
        'otp',
        'type',
        'verified',
        'expires_at',
    ];

    protected $casts = [
        'verified' => 'boolean',
        'expires_at' => 'datetime',
    ];

    /**
     * Generate a new OTP
     */
    public static function generate(string $email, string $type = 'registration'): string
    {
        // Delete old OTPs for this email and type
        self::where('email', $email)
            ->where('type', $type)
            ->delete();

        // Generate 6-digit OTP
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Create new OTP (expires in 10 minutes)
        self::create([
            'email' => $email,
            'otp' => $otp,
            'type' => $type,
            'expires_at' => Carbon::now()->addMinutes(10),
        ]);

        return $otp;
    }

    /**
     * Verify OTP
     */
    public static function verify(string $email, string $otp, string $type = 'registration'): bool
    {
        $otpRecord = self::where('email', $email)
            ->where('otp', $otp)
            ->where('type', $type)
            ->where('verified', false)
            ->where('expires_at', '>', Carbon::now())
            ->first();

        if ($otpRecord) {
            $otpRecord->update(['verified' => true]);

            return true;
        }

        return false;
    }

    /**
     * Check if OTP is valid
     */
    public static function isValid(string $email, string $type = 'registration'): bool
    {
        return self::where('email', $email)
            ->where('type', $type)
            ->where('verified', true)
            ->where('expires_at', '>', Carbon::now())
            ->exists();
    }

    /**
     * Send OTP via email
     */
    public static function sendEmail(string $email, string $otp, string $type = 'registration'): void
    {
        $subject = match ($type) {
            'registration' => 'كود التحقق - تسجيل حساب جديد',
            'password_reset' => 'كود التحقق - إعادة تعيين كلمة المرور',
            'login' => 'كود التحقق - تسجيل الدخول',
            default => 'كود التحقق',
        };

        Mail::send('emails.otp', ['otp' => $otp, 'type' => $type], function ($message) use ($email, $subject) {
            $message->to($email)
                ->subject($subject);
        });
    }

    /**
     * Clean up expired OTPs
     */
    public static function cleanup(): void
    {
        self::where('expires_at', '<', Carbon::now())->delete();
    }
}
