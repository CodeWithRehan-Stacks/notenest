@extends('layouts.auth')

@section('title', 'Verify OTP - NoteNest')

@section('content')
<div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
    <h2 class="text-2xl font-bold text-gray-900 text-center mb-2">Verify your email</h2>
    <p class="text-center text-gray-500 mb-6">We sent a 6-digit code to <strong>{{ Auth::user()->email }}</strong></p>

    <form method="POST" action="{{ route('otp.verify') }}" class="space-y-5">
        @csrf

        <div>
            <label for="otp" class="block text-sm font-medium text-gray-700 mb-1">Enter OTP</label>
            <input id="otp" name="otp" type="text" inputmode="numeric" maxlength="6"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg text-center text-2xl tracking-[0.5em] focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                placeholder="000000" required>
            @error('otp')
                <p class="mt-1 text-sm text-red-600 text-center">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
            class="w-full bg-indigo-600 text-white font-medium py-2.5 rounded-lg hover:bg-indigo-700 transition">
            Verify
        </button>
    </form>

    <form method="POST" action="{{ route('otp.resend') }}" class="mt-4">
        @csrf
        <button type="submit" class="w-full text-sm font-medium text-indigo-600 hover:text-indigo-500">
            Resend OTP
        </button>
    </form>
</div>
@endsection
