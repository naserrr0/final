<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/test-token', function (Request $request) {
    // حاول جلب أول مستخدم
    $user = \App\Models\User::first();

    if (!$user) {
        // إذا لم يكن هناك مستخدم، أنشئ واحدًا تجريبيًا
        $user = \App\Models\User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
            'role' => 'customer',
        ]);
    }

    // أنشئ توكن له
    $token = $user->createToken('test-token', ['*'])->plainTextToken;

    return response()->json([
        'message' => 'تم إنشاء التوكن بنجاح',
        'token' => $token,
        'user_id' => $user->id,
        'user_email' => $user->email,
    ]);
});
