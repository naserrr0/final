<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\CustomVerifyEmail;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Notification;

class AuthController extends Controller
{
    // تسجيل مستخدم جديد وإرسال رابط التحقق
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'خطأ في التحقق',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'phone'    => $request->phone,
            'address'  => $request->address,
        ]);

        // إرسال إشعار التحقق من البريد الإلكتروني
        Notification::send($user, new CustomVerifyEmail);

        return response()->json([
            'message' => 'تم التسجيل بنجاح. تحقق من بريدك لتفعيل الحساب.',
        ], 201);
    }

    // تسجيل دخول مع التحقق من البريد
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'خطأ في التحقق',
                'errors'  => $validator->errors()
            ], 422);
        }

        if (! Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'بيانات الدخول غير صحيحة'
            ], 401);
        }

        $user = Auth::user();

        if (! $user->hasVerifiedEmail()) {
            return response()->json([
                'message' => 'يرجى تأكيد بريدك الإلكتروني أولاً'
            ], 403);
        }

        if (! $user->is_active) {
            return response()->json([
                'message' => 'الحساب غير مفعل'
            ], 403);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'تم تسجيل الدخول بنجاح',
            'data'    => [
                'user'         => $user,
                'access_token' => $token,
                'token_type'   => 'Bearer',
            ]
        ]);
    }

    // بيانات المستخدم الحالي (يتطلب توكن وصلاحية تحقق البريد)
    public function me(Request $request)
    {
        return response()->json([
            'message' => 'تمت العملية بنجاح',
            'data'    => $request->user()
        ]);
    }

    // تسجيل الخروج
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'تم تسجيل الخروج بنجاح'
        ]);
    }

    // إعادة إرسال رابط التحقق
    public function resendVerification(Request $request)
    {
        $user = $request->user();
        if ($user->hasVerifiedEmail()) {
            return response()->json([
                'message' => 'بريدك الإلكتروني مؤكد مسبقاً'
            ], 400);
        }

        Notification::send($user, new CustomVerifyEmail);

        return response()->json([
            'message' => 'تم إرسال رابط التحقق إلى بريدك الإلكتروني'
        ]);
    }

    // التحقق عبر API (رابط موقع API/email/verify)
    public function verifyEmail(Request $request)
    {
        $validated = $request->validate([
            'id'   => 'required|integer',
            'hash' => 'required|string',
        ]);

        $user = User::findOrFail($validated['id']);

        if (! hash_equals((string) $validated['hash'], sha1($user->getEmailForVerification()))) {
            return response()->json(['message' => 'رابط التحقق غير صالح'], 400);
        }

        if ($user->hasVerifiedEmail()) {
            return response()->json(['message' => 'البريد الإلكتروني مؤكد مسبقاً']);
        }

        $user->markEmailAsVerified();

        return response()->json(['message' => 'تم تأكيد بريدك الإلكتروني بنجاح']);
    }
}
