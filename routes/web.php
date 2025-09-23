<?php

use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\ProductController;
use App\Http\Controllers\Web\CartController;
use App\Http\Controllers\Web\OrderController;
use App\Http\Controllers\Web\Admin\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Web\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Web\Admin\UserController as AdminUserController;
use App\Http\Controllers\Web\Admin\OrderController as AdminOrderController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [HomeController::class, 'search'])->name('home.search');

// Products routes (public)
Route::prefix('products')->name('products.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('/{product:slug}', [ProductController::class, 'show'])->name('show');
    Route::get('/category/{category:slug}', [ProductController::class, 'category'])->name('category');
});

// Cart routes (can be used without authentication)
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add/{product}', [CartController::class, 'add'])->name('add');
    Route::patch('/update/{product}', [CartController::class, 'update'])->name('update');
    Route::delete('/remove/{product}', [CartController::class, 'remove'])->name('remove');
    Route::delete('/clear', [CartController::class, 'clear'])->name('clear');
    Route::get('/count', [CartController::class, 'count'])->name('count'); // AJAX endpoint
});

// Authentication routes (Laravel Breeze or similar)
require __DIR__.'/auth.php';
// Protected routes - require authentication
Route::middleware(['auth', 'user.active'])->group(function () {

    // Customer order routes
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('/create', [OrderController::class, 'create'])->name('create');
        Route::post('/', [OrderController::class, 'store'])->name('store');
        Route::get('/{order:order_code}', [OrderController::class, 'show'])->name('show');
        Route::patch('/{order:order_code}/cancel', [OrderController::class, 'cancel'])->name('cancel');
    });

    // Admin routes — one group only
    Route::prefix('admin')->middleware('admin')->name('admin.')->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Categories Management
        Route::resource('categories', AdminCategoryController::class);
        Route::patch('categories/{category}/toggle', [AdminCategoryController::class, 'toggle'])->name('categories.toggle');

        // Products Management
        Route::resource('products', AdminProductController::class);
        Route::patch('products/{product}/toggle', [AdminProductController::class, 'toggle'])->name('products.toggle');
        Route::post('products/{product}/images', [AdminProductController::class, 'uploadImages'])->name('products.uploadImages');

        // Users Management
        Route::resource('users', AdminUserController::class);
        Route::patch('users/{user}/toggle', [AdminUserController::class, 'toggle'])->name('users.toggle');

        // Orders Management
        Route::resource('orders', \App\Http\Controllers\Web\Admin\OrderController::class)
            ->only(['index', 'show', 'destroy']);
        Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');
        Route::get('orders/{order}/print', [AdminOrderController::class, 'print'])->name('orders.print');
        Route::get('orders/export', [AdminOrderController::class, 'export'])->name('orders.export');
    });
});

Route::middleware(['auth', 'user.active'])->group(function () {
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('/create', [OrderController::class, 'create'])->name('create');
        Route::post('/', [OrderController::class, 'store'])->name('store');
        Route::get('/{order:order_code}', [OrderController::class, 'show'])->name('show');
        Route::patch('/{order:order_code}/cancel', [OrderController::class, 'cancel'])->name('cancel');
    });
});
