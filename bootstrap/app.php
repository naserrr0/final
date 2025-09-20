<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Laravel\Sanctum\Http\Middleware\CheckAbilities;
use Laravel\Sanctum\Http\Middleware\CheckForAnyAbility;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // تسجيل Middlewares الخاصة بـ Sanctum Abilities
        $middleware->alias([
            'abilities' => CheckAbilities::class,
            'ability' => CheckForAnyAbility::class,
        ]);

        // إذا كنت تستخدم SPA Authentication (واجهة أمامية منفصلة)
        // $middleware->statefulApi();
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // عرض الأخطاء كـ JSON إذا كان الطلب من API أو يتوقع JSON
        $exceptions->shouldRenderJsonWhen(
            fn ($request) => $request->is('api/*') || $request->expectsJson()
        );

        // معالجة أخطاء التحقق من الصحة (Validation)
        $exceptions->render(function (\Illuminate\Validation\ValidationException $e, $request) {
            return response()->json([
                'code' => 'VALIDATION_ERROR',
                'message' => 'البيانات المدخلة غير صحيحة',
                'errors' => $e->errors()
            ], 422);
        });

        // معالجة أخطاء قاعدة البيانات
        $exceptions->render(function (\Illuminate\Database\QueryException $e, $request) {
            return response()->json([
                'code' => 'DB_ERROR',
                'message' => 'خطأ في قاعدة البيانات',
                'error' => config('app.debug') ? $e->getMessage() : 'يرجى التواصل مع الدعم'
            ], 500);
        });

        // يمكنك إضافة معالجات لأخطاء أخرى حسب الحاجة:
        // مثل: 404, 403, AuthenticationException, ModelNotFoundException... إلخ
    })->create();