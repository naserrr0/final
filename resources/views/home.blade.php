@extends('layouts.app')

@section('title', 'الرئيسية - متجر إلكتروني')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-4">مرحباً بك في متجرنا الإلكتروني</h1>
                <p class="lead mb-4">اكتشف أفضل المنتجات بأسعار منافسة مع خدمة توصيل سريعة وموثوقة</p>
                <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                    <a href="{{ route('products.index') }}" class="btn btn-light btn-lg px-4 me-sm-3">
                        <i class="bi bi-shop"></i> تصفح المنتجات
                    </a>
                    <a href="#featured" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-star"></i> المنتجات المميزة
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistics -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <i class="bi bi-box-seam text-primary fs-1"></i>
                        <h3 class="mt-3">{{ number_format($stats['products_count']) }}</h3>
                        <p class="text-muted">منتج متوفر</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <i class="bi bi-grid text-success fs-1"></i>
                        <h3 class="mt-3">{{ number_format($stats['categories_count']) }}</h3>
                        <p class="text-muted">فئة مختلفة</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <i class="bi bi-people text-info fs-1"></i>
                        <h3 class="mt-3">{{ number_format($stats['total_orders']) }}</h3>
                        <p class="text-muted">طلب مكتمل</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories -->
@if($categories->count() > 0)
<section class="py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2 class="fw-bold">تصفح الفئات</h2>
                <p class="text-muted">اختر من مجموعة متنوعة من الفئات</p>
            </div>
        </div>
        <div class="row">
            @foreach($categories as $category)
            <div class="col-lg-3 col-md-6 mb-4">
                <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="text-decoration-none">
                    <div class="card product-card border-0 shadow-sm h-100">
                        @if($category->image)
                            <img src="{{ Storage::url($category->image) }}" class="card-img-top" alt="{{ $category->name }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="bi bi-grid-3x3-gap text-muted" style="font-size: 3rem;"></i>
                            </div>
                        @endif
                        <div class="card-body text-center">
                            <h5 class="card-title text-dark">{{ $category->name }}</h5>
                            <p class="card-text text-muted small">{{ $category->products_count }} منتج</p>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Featured Products -->
<section id="featured" class="py-5 bg-light">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2 class="fw-bold">المنتجات المميزة</h2>
                <p class="text-muted">أحدث وأفضل المنتجات المتوفرة</p>
            </div>
        </div>

        <div class="row">
            @forelse($featuredProducts as $product)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card product-card border-0 shadow-sm h-100">
                        @if($product->first_image)
                            <img src="{{ Storage::url($product->first_image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 250px; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 250px;">
                                <i class="bi bi-image fs-1 text-muted"></i>
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">
                            <div class="mb-2">
                                <span class="badge bg-primary">{{ $product->category->name }}</span>
                            </div>
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text text-muted small">{{ Str::limit($product->description, 80) }}</p>

                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="h4 text-primary mb-0">{{ number_format($product->price, 2) }} ر.س</span>
                                    @if($product->quantity > 0)
                                        <span class="badge bg-success">متوفر</span>
                                    @else
                                        <span class="badge bg-danger">نفذ</span>
                                    @endif
                                </div>
                                <div class="d-grid">
                                    <a href="{{ route('products.show', $product) }}" class="btn btn-outline-primary">
                                        <i class="bi bi-eye"></i> عرض التفاصيل
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="bi bi-box-seam fs-1 text-muted"></i>
                        <h3 class="mt-3">لا توجد منتجات مميزة حالياً</h3>
                        <p class="text-muted">تابعنا للحصول على أحدث المنتجات</p>
                    </div>
                </div>
            @endforelse
        </div>

        @if($featuredProducts->count() > 0)
        <div class="text-center mt-4">
            <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                <i class="bi bi-arrow-left"></i> عرض جميع المنتجات
            </a>
        </div>
        @endif
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 bg-primary text-white">
    <div class="container text-center">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <h3 class="fw-bold mb-3">هل تبحث عن شيء معين؟</h3>
                <p class="mb-4">استخدم خاصية البحث للعثور على المنتج الذي تريده بسرعة</p>
                <form action="{{ route('home.search') }}" method="GET" class="d-flex">
                    <input type="search" name="q" class="form-control me-2" placeholder="ابحث عن المنتجات..." required>
                    <button type="submit" class="btn btn-light">
                        <i class="bi bi-search"></i> بحث
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection