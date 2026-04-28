<?php

namespace App\Http\Controllers;

use App\Http\Requests\OtpVerifyRequest;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OtpController extends Controller
{
    public function __construct(private OtpService $otpService) {}

    public function showVerifyForm()
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        return view('auth.verify-otp');
    }

    public function verify(OtpVerifyRequest $request)
    {
        $user = Auth::user();

        $valid = $this->otpService->verify($user->email, $request->otp);

        if (! $valid) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP.'])->withInput();
        }

        $user->update(['email_verified_at' => now()]);
        $request->session()->put('otp_verified', true);

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Email verified successfully.');
    }

    public function send(Request $request)
    {
        $user = Auth::user();

        $this->otpService->generate($user->email);

        return back()->with('success', 'OTP has been sent to your email.');
    }

    public function resend(Request $request)
    {
        $user = Auth::user();

        if (! $this->otpService->canResend($user->email)) {
            return back()->withErrors(['otp' => 'Please wait before requesting a new OTP.']);
        }

        $this->otpService->hitResend($user->email);
        $this->otpService->generate($user->email);

        return back()->with('success', 'A new verification code has been sent to your email.');
    }
}
