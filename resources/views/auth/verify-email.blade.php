
<!-- File: resources/views/auth/verify-email.blade.php -->
@extends('layouts.app')

@section('title', 'تأكيد البريد الإلكتروني')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <i class="bi bi-envelope-check text-primary" style="font-size: 4rem;"></i>
                    </div>

                    <h2 class="card-title mb-4">تأكيد البريد الإلكتروني</h2>

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        <p class="mb-3">شكراً لك على التسجيل!</p>
                        <p class="mb-0">قبل البدء، يرجى تأكيد عنوان بريدك الإلكتروني من خلال النقر على الرابط الذي أرسلناه إليك.</p>
                    </div>

                    <div class="user-info mb-4 p-3 bg-light rounded">
                        <div class="d-flex align-items-center justify-content-center">
                            <i class="bi bi-person-circle text-primary fs-3 me-3"></i>
                            <div>
                                <h6 class="mb-0">{{ auth()->user()->name }}</h6>
                                <small class="text-muted">{{ auth()->user()->email }}</small>
                            </div>
                        </div>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle"></i>
                            {{ session('error') }}
                        </div>
                    @endif

                    <p class="text-muted mb-4">إذا لم تستلم الرسالة، يمكنك طلب إرسال رابط جديد:</p>

                    <div class="d-grid gap-2">
                        <form method="POST" action="{{ route('verification.send') }}">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-lg w-100" id="resendBtn">
                                <i class="bi bi-envelope"></i> إعادة إرسال رابط التأكيد
                            </button>
                        </form>

                        <div class="mt-3">
                            <a href="{{ route('logout') }}" 
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                               class="btn btn-outline-secondary">
                                <i class="bi bi-box-arrow-right"></i> تسجيل الخروج
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </div>

                    <div class="mt-4">
                        <small class="text-muted">
                            <i class="bi bi-shield-check"></i>
                            هذه الخطوة مهمة لحماية حسابك وضمان أمان بياناتك
                        </small>
                    </div>
                </div>
            </div>

            <!-- نصائح مفيدة -->
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-lightbulb"></i> نصائح مفيدة</h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="bi bi-check2 text-success"></i>
                            تحقق من مجلد الرسائل غير المرغوب فيها (Spam)
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check2 text-success"></i>
                            تأكد من صحة عنوان البريد الإلكتروني
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check2 text-success"></i>
                            انتظر بضع دقائق قبل طلب إعادة الإرسال
                        </li>
                        <li class="mb-0">
                            <i class="bi bi-check2 text-success"></i>
                            الرابط صالح لمدة 60 دقيقة فقط
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const resendBtn = document.getElementById('resendBtn');
    let cooldownTime = 60; // 60 ثانية

    // التحقق من وجود cooldown في localStorage
    const lastResent = localStorage.getItem('email_resent_at');
    if (lastResent) {
        const timeDiff = Math.floor((Date.now() - parseInt(lastResent)) / 1000);
        if (timeDiff < cooldownTime) {
            startCooldown(cooldownTime - timeDiff);
        }
    }

    resendBtn.addEventListener('click', function(e) {
        if (resendBtn.disabled) {
            e.preventDefault();
            return;
        }

        localStorage.setItem('email_resent_at', Date.now().toString());
        startCooldown(cooldownTime);
    });

    function startCooldown(seconds) {
        resendBtn.disabled = true;

        const originalText = resendBtn.innerHTML;

        const countdown = setInterval(() => {
            resendBtn.innerHTML = `<i class="bi bi-hourglass-split"></i> انتظر ${seconds} ثانية`;
            seconds--;

            if (seconds < 0) {
                clearInterval(countdown);
                resendBtn.disabled = false;
                resendBtn.innerHTML = originalText;
            }
        }, 1000);
    }
});
</script>
@endsection
