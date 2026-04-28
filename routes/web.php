<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\PublicNoteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check() && session('otp_verified')) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:login');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// OTP routes
Route::middleware(['auth', 'throttle:otp'])->group(function () {
    Route::get('/verify-otp', [OtpController::class, 'showVerifyForm'])->name('otp.verify.form');
    Route::post('/send-otp', [OtpController::class, 'send'])->name('otp.send');
    Route::post('/verify-otp', [OtpController::class, 'verify'])->name('otp.verify');
    Route::post('/resend-otp', [OtpController::class, 'resend'])->name('otp.resend');
});

// Protected routes
Route::middleware(['auth', 'verified.otp'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/notes', [NoteController::class, 'index'])->name('notes.index');
    Route::get('/notes/create', [NoteController::class, 'create'])->name('notes.create');
    Route::post('/notes', [NoteController::class, 'store'])->name('notes.store');
    Route::get('/notes/{note}/edit', [NoteController::class, 'edit'])->name('notes.edit');
    Route::put('/notes/{note}', [NoteController::class, 'update'])->name('notes.update');
    Route::delete('/notes/{note}', [NoteController::class, 'destroy'])->name('notes.destroy');
    Route::patch('/notes/{note}/toggle-public', [NoteController::class, 'togglePublic'])->name('notes.toggle-public');
    Route::post('/notes/preview', [NoteController::class, 'preview'])->name('notes.preview');

    Route::post('/users/{user}/follow', [FollowController::class, 'store'])->name('follow.store');
    Route::delete('/users/{user}/follow', [FollowController::class, 'destroy'])->name('follow.destroy');

    Route::post('/notes/{note}/like', [LikeController::class, 'store'])->name('likes.store');
    Route::delete('/notes/{note}/like', [LikeController::class, 'destroy'])->name('likes.destroy');
});

// Public routes
Route::get('/explore', [PublicNoteController::class, 'index'])->name('public.notes');
Route::get('/trending', [PublicNoteController::class, 'trending'])->name('public.trending');
Route::get('/note/{note:slug}', [PublicNoteController::class, 'show'])->name('public.note.show');
