<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\AdminController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
       Route::get('email/verify', [AuthController::class, 'verifyEmail'])->name('api.verification.verify');
       Route::post('email/resend', [AuthController::class, 'resendVerification']);
    // Public routes
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);
    });

    Route::get('categories', [CategoryController::class, 'index']);
    Route::get('products', [ProductController::class, 'index']);
    Route::get('products/{product:slug}', [ProductController::class, 'show']);

    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {

        Route::prefix('auth')->group(function () {
            Route::get('me', [AuthController::class, 'me']);
            Route::post('logout', [AuthController::class, 'logout']);
        });

        // Customer only
        Route::middleware('role:customer')->group(function () {
            Route::prefix('orders')->group(function () {
                Route::get('/', [OrderController::class, 'index']);
                Route::post('/', [OrderController::class, 'store']);
                Route::get('{order:order_code}', [OrderController::class, 'show']);
            });
        });

        // Admin only
        Route::prefix('admin')->middleware('role:admin')->group(function () {
            // Dashboard
            Route::get('dashboard', [AdminController::class, 'dashboard']);

            // Users
            Route::get('users', [AdminController::class, 'users']);
            Route::patch('users/{user}/toggle', [AdminController::class, 'toggleUser']);

            // Categories (CRUD except index/show)
            Route::apiResource('categories', CategoryController::class)->except(['index', 'show']);

            // Products (CRUD except index/show)
            Route::apiResource('products', ProductController::class)->except(['index', 'show']);
            Route::post('products/{product}/images', [ProductController::class, 'uploadImages']);

            // Orders
            Route::get('orders', [AdminController::class, 'orders']);
            Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus']);
        });
    });
});