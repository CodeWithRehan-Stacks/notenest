<?php

namespace App\Services;

use App\Jobs\SendOtpEmail;
use App\Models\Otp;
use Illuminate\Support\Facades\RateLimiter;

class OtpService
{
    private const EXPIRY_MINUTES = 5;
    private const MAX_ATTEMPTS = 5;
    private const ATTEMPT_DECAY_SECONDS = 300;

    private const RESEND_LIMIT = 3;
    private const RESEND_DECAY_SECONDS = 60;

    public function generate(string $email): Otp
    {
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // remove old OTPs
        Otp::where('email', $email)->delete();

        $record = Otp::create([
            'email' => $email,
            'otp' => $otp,
            'expires_at' => now()->addMinutes(self::EXPIRY_MINUTES),
        ]);

        SendOtpEmail::dispatch($email, $otp);

        return $record;
    }

    public function verify(string $email, string $inputOtp): bool
    {
        if ($this->tooManyAttempts($email)) {
            return false;
        }

        $otpRecord = Otp::where('email', $email)->latest()->first();

        if (! $otpRecord) {
            return false;
        }

        // expired check
        if (now()->greaterThan($otpRecord->expires_at)) {
            return false;
        }

        // wrong otp
        if ($otpRecord->otp !== $inputOtp) {
            $this->hitAttempt($email);
            return false;
        }

        // success → cleanup
        $otpRecord->delete();
        $this->clearAttempts($email);

        return true;
    }

    public function canResend(string $email): bool
    {
        $key = "resend-otp:$email";

        return ! RateLimiter::tooManyAttempts($key, self::RESEND_LIMIT);
    }

    public function hitResend(string $email): void
    {
        $key = "resend-otp:$email";
        RateLimiter::hit($key, self::RESEND_DECAY_SECONDS);
    }

    public function remainingResendAttempts(string $email): int
    {
        $key = "resend-otp:$email";
        return RateLimiter::remaining($key, self::RESEND_LIMIT);
    }

    private function hitAttempt(string $email): void
    {
        $key = "otp-attempts:$email";
        RateLimiter::hit($key, self::ATTEMPT_DECAY_SECONDS);
    }

    private function tooManyAttempts(string $email): bool
    {
        $key = "otp-attempts:$email";
        return RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS);
    }

    private function clearAttempts(string $email): void
    {
        RateLimiter::clear("otp-attempts:$email");
    }
}