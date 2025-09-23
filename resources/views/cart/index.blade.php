<!-- File: resources/views/cart/index.blade.php -->

@extends('layouts.app')

@section('title', 'سلة التسوق')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">الرئيسية</a></li>
                    <li class="breadcrumb-item active">سلة التسوق</li>
                </ol>
            </nav>
            <h1><i class="bi bi-cart3"></i> سلة التسوق</h1>
        </div>
    </div>

    @if(count($cartItems) > 0)
    <div class="row mt-4">
        <div class="col-lg-8">
            <!-- Cart Items -->
            @foreach($cartItems as $item)
            <div class="card mb-3">
                <div class="row g-0">
                    <div class="col-md-3">
                        @if($item['product']->first_image)
                            <img src="{{ Storage::url($item['product']->first_image) }}" class="img-fluid rounded-start h-100" alt="{{ $item['product']->name }}" style="object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center h-100">
                                <i class="bi bi-image fs-1 text-muted"></i>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-9">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5 class="card-title">{{ $item['product']->name }}</h5>
                                    <p class="card-text text-muted">{{ $item['product']->category->name }}</p>
                                    <p class="card-text">
                                        <span class="text-primary fw-bold">{{ number_format($item['product']->price, 2) }} ر.س</span>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <!-- Quantity Controls -->
                                        <div class="d-flex align-items-center">
                                            <form action="{{ route('cart.update', $item['product']) }}" method="POST" class="me-2">
                                                @csrf
                                                @method('PATCH')
                                                <div class="input-group input-group-sm" style="width: 120px;">
                                                    <button class="btn btn-outline-secondary" type="button" onclick="decreaseQuantity(this)">-</button>
                                                    <input type="number" name="quantity" class="form-control text-center" value="{{ $item['quantity'] }}" min="1" max="{{ $item['product']->quantity }}">
                                                    <button class="btn btn-outline-secondary" type="button" onclick="increaseQuantity(this)">+</button>
                                                </div>
                                                <button type="submit" class="btn btn-sm btn-primary mt-1">تحديث</button>
                                            </form>
                                        </div>

                                        <!-- Remove Button -->
                                        <form action="{{ route('cart.remove', $item['product']) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('هل أنت متأكد من حذف هذا المنتج؟')">
                                                <i class="bi bi-trash"></i> حذف
                                            </button>
                                        </form>
                                    </div>

                                    <div class="text-end mt-2">
                                        <span class="h6">المجموع: <span class="text-primary">{{ number_format($item['subtotal'], 2) }} ر.س</span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

            <!-- Clear Cart -->
            <div class="text-end">
                <form action="{{ route('cart.clear') }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger" onclick="return confirm('هل أنت متأكد من مسح السلة بالكامل؟')">
                        <i class="bi bi-trash"></i> مسح السلة
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Order Summary -->
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-receipt"></i> ملخص الطلب</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>المجموع الفرعي:</span>
                        <span>{{ number_format($total, 2) }} ر.س</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>الشحن:</span>
                        <span class="text-success">مجاني</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <strong>المجموع الكلي:</strong>
                        <strong class="text-primary">{{ number_format($total, 2) }} ر.س</strong>
                    </div>

                    @auth
                        <div class="d-grid">
                            <a href="{{ route('orders.create') }}" class="btn btn-primary btn-lg">
                                <i class="bi bi-credit-card"></i> إتمام الطلب
                            </a>
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <small><i class="bi bi-info-circle"></i> يجب تسجيل الدخول لإتمام الطلب</small>
                        </div>
                        <div class="d-grid">
                            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                                <i class="bi bi-box-arrow-in-right"></i> تسجيل الدخول
                            </a>
                        </div>
                    @endauth
                </div>
            </div>

            <!-- Continue Shopping -->
            <div class="mt-3">
                <a href="{{ route('products.index') }}" class="btn btn-outline-primary w-100">
                    <i class="bi bi-arrow-left"></i> متابعة التسوق
                </a>
            </div>
        </div>
    </div>
    @else
    <!-- Empty Cart -->
    <div class="text-center py-5">
        <i class="bi bi-cart-x fs-1 text-muted"></i>
        <h3 class="mt-3">سلة التسوق فارغة</h3>
        <p class="text-muted">لم تقم بإضافة أي منتجات إلى سلة التسوق بعد</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
            <i class="bi bi-shop"></i> ابدأ التسوق الآن
        </a>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
function increaseQuantity(button) {
    const input = button.parentElement.querySelector('input[type=number]');
    const max = parseInt(input.getAttribute('max'));
    if (parseInt(input.value) < max) {
        input.value = parseInt(input.value) + 1;
    }
}

function decreaseQuantity(button) {
    const input = button.parentElement.querySelector('input[type=number]');
    if (parseInt(input.value) > 1) {
        input.value = parseInt(input.value) - 1;
    }
}
</script>
@endsection