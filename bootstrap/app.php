<?php

/**
 * Updated bootstrap/app.php for Laravel 11
 * Complete Admin Panel Integration
 */

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // تسجيل middleware aliases
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'user.active' => \App\Http\Middleware\CheckUserActive::class,
            'cors' => \App\Http\Middleware\CorsMiddleware::class,
            'verified' => \App\Http\Middleware\EnsureEmailIsVerified::class, // إضافة هذا
        ]);

      

        // إعدادات API middleware
        $middleware->api(prepend: [
            \App\Http\Middleware\CorsMiddleware::class,
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        ]);

        // تطبيق middleware على مجموعة web
        $middleware->web(append: [
            \App\Http\Middleware\CheckUserActive::class,
        ]);

        // إعداد CORS إذا كان مطلوباً
        $middleware->api(prepend: [
            \Illuminate\Http\Middleware\HandleCors::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // عرض الأخطاء كـ JSON إذا كان الطلب من API أو يتوقع JSON
        $exceptions->shouldRenderJsonWhen(
            fn ($request) => $request->is('api/*') || $request->expectsJson()
        );

        // معالجة أخطاء التحقق من الصحة (Validation)
        $exceptions->render(function (\Illuminate\Validation\ValidationException $e, $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'code' => 'VALIDATION_ERROR',
                    'message' => 'البيانات المدخلة غير صحيحة',
                    'errors' => $e->errors()
                ], 422);
            }

            return back()->withErrors($e->errors())->withInput();
        });

        // معالجة أخطاء قاعدة البيانات
        $exceptions->render(function (\Illuminate\Database\QueryException $e, $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'code' => 'DB_ERROR',
                    'message' => 'خطأ في قاعدة البيانات',
                    'error' => config('app.debug') ? $e->getMessage() : 'يرجى التواصل مع الدعم'
                ], 500);
            }

            return back()->with('error', 'حدث خطأ في النظام، يرجى المحاولة مرة أخرى');
        });

        // معالجة استثناءات المصادقة
        $exceptions->render(function (\Illuminate\Auth\AuthenticationException $e, $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'يجب تسجيل الدخول أولاً'
                ], 401);
            }

            return redirect()->guest(route('login'));
        });

        // معالجة استثناءات الأذونات
        $exceptions->render(function (\Illuminate\Auth\Access\AuthorizationException $e, $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'ليس لديك صلاحية للوصول'
                ], 403);
            }

            abort(403, 'غير مصرح لك بالوصول لهذه الصفحة');
        });

        // معالجة 404 Not Found
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'الصفحة المطلوبة غير موجودة'
                ], 404);
            }

            return response()->view('errors.404', [], 404);
        });

        // معالجة 500 Server Error
        $exceptions->render(function (\Exception $e, $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'خطأ في الخادم',
                    'error' => config('app.debug') ? $e->getMessage() : 'يرجى المحاولة مرة أخرى'
                ], 500);
            }

            if (!config('app.debug')) {
                return response()->view('errors.500', [], 500);
            }
        });
    })->create();

?>