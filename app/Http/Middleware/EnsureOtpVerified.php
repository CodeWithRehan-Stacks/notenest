<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOtpVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        // 🔐 Must be logged in first
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = $request->user();

        // ✅ If already OTP verified → allow access
        if ($user->email_verified_at && session('otp_verified')) {
            return $next($request);
        }

        // ❌ If NOT verified → block access
        if (!in_array($request->route()->getName(), [
            'otp.verify.form',
            'otp.verify.submit',
            'otp.resend',
            'logout',
        ])) {
            return redirect()->route('otp.verify.form')
                ->with('error', 'Please verify your OTP before accessing the dashboard.');
        }

        return $next($request);
    }
}