
@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">الرئيسية</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">المنتجات</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a></li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Product Images -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                @if($product->first_image)
                    <img src="{{ Storage::url($product->first_image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 400px; object-fit: cover;">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center" style="height: 400px;">
                        <i class="bi bi-image" style="font-size: 5rem; color: #ccc;"></i>
                    </div>
                @endif
            </div>

            @if($product->images && count($product->images) > 1)
            <div class="row mt-3">
                @foreach($product->images as $image)
                <div class="col-3">
                    <img src="{{ Storage::url($image) }}" class="img-thumbnail" alt="{{ $product->name }}" style="height: 80px; object-fit: cover;">
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <!-- Product Info -->
        <div class="col-lg-6">
            <div class="mb-3">
                <span class="badge bg-primary fs-6">{{ $product->category->name }}</span>
            </div>

            <h1 class="mb-3">{{ $product->name }}</h1>

            <div class="mb-4">
                <span class="h2 text-primary">{{ number_format($product->price, 2) }} ر.س</span>
            </div>

            <div class="mb-4">
                @if($product->quantity > 0)
                    <span class="badge bg-success fs-6">
                        <i class="bi bi-check-circle"></i> متوفر ({{ $product->quantity }} قطعة)
                    </span>
                @else
                    <span class="badge bg-danger fs-6">
                        <i class="bi bi-x-circle"></i> غير متوفر
                    </span>
                @endif
            </div>

            <div class="mb-4">
                <h5>الوصف:</h5>
                <p class="text-muted">{{ $product->description }}</p>
            </div>

            @if($product->quantity > 0)
            <form action="{{ route('cart.add', $product) }}" method="POST">
                @csrf
                <div class="row align-items-end mb-4">
                    <div class="col-md-3">
                        <label class="form-label">الكمية:</label>
                        <input type="number" name="quantity" class="form-control" value="1" min="1" max="{{ $product->quantity }}" required>
                    </div>
                    <div class="col-md-9">
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="bi bi-cart-plus"></i> إضافة إلى السلة
                        </button>
                    </div>
                </div>
            </form>
            @else
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle"></i> هذا المنتج غير متوفر حالياً
            </div>
            @endif

            <!-- Product Features -->
            <div class="row text-center mt-5">
                <div class="col-4">
                    <i class="bi bi-truck text-primary fs-2"></i>
                    <p class="small mt-2">شحن سريع</p>
                </div>
                <div class="col-4">
                    <i class="bi bi-arrow-counterclockwise text-primary fs-2"></i>
                    <p class="small mt-2">إرجاع مجاني</p>
                </div>
                <div class="col-4">
                    <i class="bi bi-headset text-primary fs-2"></i>
                    <p class="small mt-2">دعم 24/7</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <div class="mt-5">
        <h3 class="mb-4">منتجات مشابهة</h3>
        <div class="row">
            @foreach($relatedProducts as $related)
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card product-card border-0 shadow-sm h-100">
                    @if($related->first_image)
                        <img src="{{ Storage::url($related->first_image) }}" class="card-img-top" alt="{{ $related->name }}" style="height: 200px; object-fit: cover;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="bi bi-image fs-1 text-muted"></i>
                        </div>
                    @endif

                    <div class="card-body">
                        <h6 class="card-title">{{ $related->name }}</h6>
                        <p class="card-text h5 text-primary">{{ number_format($related->price, 2) }} ر.س</p>
                        <a href="{{ route('products.show', $related) }}" class="btn btn-outline-primary btn-sm">
                            عرض التفاصيل
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    // Update cart count after adding item
    document.querySelector('form').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success message
                const alert = document.createElement('div');
                alert.className = 'alert alert-success alert-dismissible fade show';
                alert.innerHTML = `
                    <i class="bi bi-check-circle"></i> ${data.message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                document.querySelector('.container').insertBefore(alert, document.querySelector('.row'));

                // Update cart count
                if (window.updateCartCount) {
                    window.updateCartCount();
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    });
</script>
@endsection