
<!-- File: resources/views/orders/create.blade.php -->
@extends('layouts.app')

@section('title', 'إتمام الطلب')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">الرئيسية</a></li>
            <li class="breadcrumb-item"><a href="{{ route('cart.index') }}">سلة التسوق</a></li>
            <li class="breadcrumb-item active">إتمام الطلب</li>
        </ol>
    </nav>

    <h1 class="mb-4"><i class="bi bi-credit-card"></i> إتمام الطلب</h1>

    <div class="row">
        <!-- معلومات العميل وعنوان التوصيل -->
        <div class="col-lg-8">
            <form id="checkoutForm" action="{{ route('orders.store') }}" method="POST">
                @csrf

                <!-- معلومات العميل -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0"><i class="bi bi-person"></i> معلومات العميل</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">الاسم الكامل</label>
                                <input type="text" class="form-control" value="{{ $user->name }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">البريد الإلكتروني</label>
                                <input type="email" class="form-control" value="{{ $user->email }}" readonly>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- عنوان التوصيل -->
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="card-title mb-0"><i class="bi bi-geo-alt"></i> عنوان التوصيل</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">المدينة <span class="text-danger">*</span></label>
                                <input type="text" name="city" class="form-control @error('city') is-invalid @enderror" 
                                       value="{{ old('city', $user->address_city ?? '') }}" required>
                                @error('city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">رقم الهاتف <span class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                                       value="{{ old('phone', $user->phone ?? '') }}" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">عنوان الشارع التفصيلي <span class="text-danger">*</span></label>
                            <textarea name="street" class="form-control @error('street') is-invalid @enderror" 
                                      rows="3" required>{{ old('street', $user->address_street ?? '') }}</textarea>
                            @error('street')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">ملاحظات إضافية (اختيارية)</label>
                            <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" 
                                      rows="2" placeholder="أي ملاحظات خاصة بالتوصيل...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- طريقة الدفع (معطلة مؤقتاً) -->
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="card-title mb-0"><i class="bi bi-credit-card-2-front"></i> طريقة الدفع</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i>
                            <strong>الدفع عند الاستلام:</strong> سيتم الدفع نقداً عند استلام الطلب
                        </div>

                        <!-- طرق الدفع المستقبلية (معطلة) -->
                        <div class="payment-options" style="opacity: 0.5; pointer-events: none;">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod" checked disabled>
                                <label class="form-check-label" for="cod">
                                    <i class="bi bi-cash"></i> الدفع عند الاستلام
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="payment_method" id="credit_card" value="credit_card" disabled>
                                <label class="form-check-label" for="credit_card">
                                    <i class="bi bi-credit-card"></i> بطاقة ائتمانية (قريباً)
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="payment_method" id="bank_transfer" value="bank_transfer" disabled>
                                <label class="form-check-label" for="bank_transfer">
                                    <i class="bi bi-bank"></i> تحويل بنكي (قريباً)
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="payment_method" id="paypal" value="paypal" disabled>
                                <label class="form-check-label" for="paypal">
                                    <i class="bi bi-paypal"></i> PayPal (قريباً)
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- أزرار العمل -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('cart.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-right"></i> العودة للسلة
                    </a>
                    <button type="submit" class="btn btn-primary btn-lg" id="submitOrder">
                        <i class="bi bi-check-circle"></i> تأكيد الطلب
                    </button>
                </div>
            </form>
        </div>

        <!-- ملخص الطلب -->
        <div class="col-lg-4">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-header bg-dark text-white">
                    <h5 class="card-title mb-0"><i class="bi bi-receipt"></i> ملخص الطلب</h5>
                </div>
                <div class="card-body p-0">
                    <!-- عناصر السلة -->
                    <div class="list-group list-group-flush">
                        @foreach($cartItems as $item)
                        <div class="list-group-item">
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    @if($item['product']->first_image)
                                        <img src="{{ Storage::url($item['product']->first_image) }}" 
                                             alt="{{ $item['product']->name }}" 
                                             class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                             style="width: 50px; height: 50px;">
                                            <i class="bi bi-image text-muted"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ $item['product']->name }}</h6>
                                    <div class="d-flex justify-content-between">
                                        <small class="text-muted">{{ $item['quantity'] }} × {{ number_format($item['product']->price, 2) }} ر.س</small>
                                        <strong>{{ number_format($item['subtotal'], 2) }} ر.س</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- تفاصيل التكلفة -->
                    <div class="card-footer">
                        <div class="d-flex justify-content-between mb-2">
                            <span>المجموع الفرعي:</span>
                            <span>{{ number_format($total, 2) }} ر.س</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>الشحن:</span>
                            <span class="text-success">مجاني</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>الضريبة:</span>
                            <span>0.00 ر.س</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <strong>المجموع الكلي:</strong>
                            <strong class="text-primary">{{ number_format($total, 2) }} ر.س</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ضمانات الخدمة -->
            <div class="card mt-4">
                <div class="card-body">
                    <h6 class="card-title">ضمانات الخدمة</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="bi bi-shield-check text-success"></i>
                            ضمان إرجاع المنتجات خلال 14 يوم
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-truck text-primary"></i>
                            توصيل مجاني لجميع المناطق
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-headset text-info"></i>
                            خدمة عملاء 24/7
                        </li>
                        <li class="mb-0">
                            <i class="bi bi-lock text-warning"></i>
                            دفع آمن ومضمون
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
    const form = document.getElementById('checkoutForm');
    const submitBtn = document.getElementById('submitOrder');

    form.addEventListener('submit', function(e) {
        // تعطيل الزر لمنع الإرسال المتكرر
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> جاري معالجة الطلب...';

        // إعادة تفعيل الزر في حالة وجود خطأ في الإرسال
        setTimeout(() => {
            if (submitBtn.disabled) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="bi bi-check-circle"></i> تأكيد الطلب';
            }
        }, 10000);
    });

    // التحقق من صحة الحقول المطلوبة
    const requiredFields = ['city', 'phone', 'street'];

    requiredFields.forEach(fieldName => {
        const field = document.querySelector(`[name="${fieldName}"]`);
        if (field) {
            field.addEventListener('blur', function() {
                if (this.value.trim() === '') {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                }
            });
        }
    });
});
</script>
@endsection
