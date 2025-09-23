<?php

namespace App\Http\Controllers\Auth;

// File: app/Http/Controllers/Auth/VerificationController.php



use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerificationController extends Controller
{ 
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('signed')->only('verify');
        $this->middleware('throttle:6,1')->only('verify', 'resend');
    }

    /**
     * عرض صفحة تأكيد البريد الإلكتروني
     */
    public function notice()
    {
        if (Auth::user()->hasVerifiedEmail()) {
            return redirect()->intended('/');
        }

        return view('auth.verify-email');
    }

    /**
     * تأكيد البريد الإلكتروني
     */
    public function verify(EmailVerificationRequest $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect('/')->with('success', 'البريد الإلكتروني مؤكد مسبقاً');
        }

        if ($request->user()->markEmailAsVerified()) {
            event(new Verified($request->user()));
        }

        return redirect('/')->with('success', 'تم تأكيد البريد الإلكتروني بنجاح! مرحباً بك في موقعنا.');
    }

    /**
     * إعادة إرسال رابط التأكيد
     */
    public function resend(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect('/')->with('info', 'البريد الإلكتروني مؤكد مسبقاً');
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('success', 'تم إرسال رابط التأكيد إلى بريدك الإلكتروني');
    }
}
