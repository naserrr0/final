
<!-- File: resources/views/auth/verify-success.blade.php -->
@extends('layouts.app')

@section('title', 'تم تأكيد البريد الإلكتروني')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
                    </div>

                    <h2 class="text-success mb-4">تم تأكيد البريد الإلكتروني بنجاح!</h2>

                    <div class="alert alert-success">
                        <i class="bi bi-shield-check"></i>
                        <p class="mb-0">مرحباً بك في {{ config('app.name') }}! حسابك الآن مفعل بالكامل.</p>
                    </div>

                    <div class="user-welcome mb-4 p-3 bg-light rounded">
                        <h5 class="mb-2">مرحباً {{ auth()->user()->name }}!</h5>
                        <p class="text-muted mb-0">يمكنك الآن الاستفادة من جميع ميزات الموقع</p>
                    </div>

                    <div class="row text-center mb-4">
                        <div class="col-4">
                            <i class="bi bi-shop text-primary fs-2"></i>
                            <p class="small mt-2 mb-0">تسوق المنتجات</p>
                        </div>
                        <div class="col-4">
                            <i class="bi bi-cart text-info fs-2"></i>
                            <p class="small mt-2 mb-0">إضافة للسلة</p>
                        </div>
                        <div class="col-4">
                            <i class="bi bi-truck text-success fs-2"></i>
                            <p class="small mt-2 mb-0">طلب وتوصيل</p>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="{{ route('home') }}" class="btn btn-primary btn-lg">
                            <i class="bi bi-house"></i> الذهاب للرئيسية
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-primary">
                            <i class="bi bi-shop"></i> تصفح المنتجات
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
