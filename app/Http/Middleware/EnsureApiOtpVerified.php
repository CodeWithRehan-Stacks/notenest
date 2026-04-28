<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApiOtpVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->email_verified_at) {
            return response()->json(['message' => 'Email not verified. Please verify your OTP first.'], 403);
        }
        else if (! session('otp_verified')) {
            return response()->json(['message' => 'OTP not verified. Please verify your OTP first.'], 403);
        }

        return $next($request);
    }
}
