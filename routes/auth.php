<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\OrderController;
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
         ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
         ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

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

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
         ->name('logout');
});
use App\Http\Controllers\Auth\VerificationController;

// Email Verification Routes
Route::middleware('auth')->group(function () {
    // صفحة إشعار التحقق
    Route::get('/email/verify', [VerificationController::class, 'notice'])
         ->name('verification.notice');

    // رابط التحقق
    Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])
         ->middleware(['signed', 'throttle:6,1'])
         ->name('verification.verify');

    // إعادة إرسال رابط التحقق
    Route::post('/email/verification-notification', [VerificationController::class, 'resend'])
         ->middleware('throttle:6,1')
         ->name('verification.send');
});

// // تحديث المسارات المحمية لتشمل التحقق من البريد
// Route::middleware(['auth', 'user.active', 'verified'])->group(function () {
//     // طلبات العملاء
//     Route::prefix('orders')->name('orders.')->group(function () {
//         Route::get('/', [OrderController::class, 'index'])->name('index');
//         Route::get('/create', [OrderController::class, 'create'])->name('create');
//         Route::post('/', [OrderController::class, 'store'])->name('store');
//         Route::get('/{order:order_code}', [OrderController::class, 'show'])->name('show');
//         Route::patch('/{order:order_code}/cancel', [OrderController::class, 'cancel'])->name('cancel');
//     });

    // المسارات الأخرى التي تتطلب تأكيد البريد...
// });
