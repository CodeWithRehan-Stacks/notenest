<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\FollowController;
use App\Http\Controllers\Api\LikeController;
use App\Http\Controllers\Api\NoteController;
use App\Http\Controllers\Api\OtpController;
use App\Http\Controllers\Api\PublicNoteController;
use App\Http\Controllers\AuthController as ControllersAuthController;
use App\Http\Controllers\DashboardController as ControllersDashboardController;
use App\Http\Controllers\FollowController as ControllersFollowController;
use App\Http\Controllers\LikeController as ControllersLikeController;
use App\Http\Controllers\NoteController as ControllersNoteController;
use App\Http\Controllers\OtpController as ControllersOtpController;
use App\Http\Controllers\PublicNoteController as ControllersPublicNoteController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [ControllersAuthController::class, 'register'])->middleware('throttle:login');
Route::post('/login', [ControllersAuthController::class, 'login'])->middleware('throttle:login');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [ControllersAuthController::class, 'logout']);

    Route::middleware('throttle:otp')->group(function () {
        Route::post('/send-otp', [ControllersOtpController::class, 'send']);
        Route::post('/verify-otp', [ControllersOtpController::class, 'verify']);
        Route::post('/resend-otp', [ControllersOtpController::class, 'resend']);
    });

    Route::middleware('verified.api.otp')->group(function () {
        Route::get('/dashboard', [ControllersDashboardController::class, 'index']);

        Route::get('/notes', [ControllersNoteController::class, 'index']);
        Route::post('/notes', [ControllersNoteController::class, 'store']);
        Route::get('/notes/{note}', [ControllersNoteController::class, 'show']);
        Route::put('/notes/{note}', [ControllersNoteController::class, 'update']);
        Route::delete('/notes/{note}', [ControllersNoteController::class, 'destroy']);

        Route::post('/notes/{note}/like', [ControllersLikeController::class, 'store']);
        Route::delete('/notes/{note}/like', [ControllersLikeController::class, 'destroy']);

        Route::post('/users/{user}/follow', [ControllersFollowController::class, 'store']);
        Route::delete('/users/{user}/follow', [ControllersFollowController::class, 'destroy']);
    });
});

Route::get('/explore', [ControllersPublicNoteController::class, 'index']);
Route::get('/trending', [ControllersPublicNoteController::class, 'trending']);
Route::get('/note/{note:slug}', [ControllersPublicNoteController::class, 'show']);
