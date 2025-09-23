<?php

use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\ProductController;
use App\Http\Controllers\Web\CartController;
use App\Http\Controllers\Web\OrderController;
use App\Http\Controllers\Web\Admin\DashboardController;
use App\Http\Controllers\Web\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Web\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Web\Admin\UserController as AdminUserController;
use App\Http\Controllers\Web\Admin\OrderController as AdminOrderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// عرض المنتجات والفئات للجميع
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [HomeController::class, 'search'])->name('home.search');
Route::prefix('products')->name('products.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('/{product:slug}', [ProductController::class, 'show'])->name('show');
    Route::get('/category/{category:slug}', [ProductController::class, 'category'])->name('category');
});

// مصادقة Laravel Breeze
require __DIR__.'/auth.php';

// يعتمد تسجيل الدخول على تحقق البريد تلقائياً في LoginController

// عمليات السلة والطلبات تتطلب مصادقة وتحقق بريد
Route::middleware(['auth', 'user.active'])->group(function () {
    // سلة التسوق
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('index');
        Route::post('/add/{product}', [CartController::class, 'add'])->name('add');
        Route::patch('/update/{product}', [CartController::class, 'update'])->name('update');
        Route::delete('/remove/{product}', [CartController::class, 'remove'])->name('remove');
        Route::delete('/clear', [CartController::class, 'clear'])->name('clear');
        Route::get('/count', [CartController::class, 'count'])->name('count');
    });

    // طلبات العميل
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('/create', [OrderController::class, 'create'])->name('create');
        Route::post('/', [OrderController::class, 'store'])->name('store');
        Route::get('/{order:order_code}', [OrderController::class, 'show'])->name('show');
        Route::patch('/{order:order_code}/cancel', [OrderController::class, 'cancel'])->name('cancel');
    });

    // لوحة إدارة الأدمن
    Route::prefix('admin')->middleware('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // إدارة الفئات
        Route::resource('categories', AdminCategoryController::class);
        Route::patch('categories/{category}/toggle', [AdminCategoryController::class, 'toggle'])->name('categories.toggle');

        // إدارة المنتجات
        Route::resource('products', AdminProductController::class);
        Route::patch('products/{product}/toggle', [AdminProductController::class, 'toggle'])->name('products.toggle');
        Route::post('products/{product}/images', [AdminProductController::class, 'uploadImages'])->name('products.uploadImages');

        // إدارة المستخدمين
        Route::resource('users', AdminUserController::class);
        Route::patch('users/{user}/toggle', [AdminUserController::class, 'toggle'])->name('users.toggle');

        // إدارة الطلبات
        Route::resource('orders', AdminOrderController::class)->only(['index','show','destroy']);
        Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');
        Route::get('orders/{order}/print', [AdminOrderController::class, 'print'])->name('orders.print');
        Route::get('orders/export', [AdminOrderController::class, 'export'])->name('orders.export');
    });
});

// صفحة "قيد الإضافة قريباً" لأي مسار غير موجود
Route::fallback(function () {
    return view('coming-soon');
});
