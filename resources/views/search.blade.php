@extends('layouts.app')

@section('title', 'نتائج البحث عن: ' . $query)

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">الرئيسية</a></li>
                    <li class="breadcrumb-item active">نتائج البحث</li>
                </ol>
            </nav>
            <h1>نتائج البحث عن: "{{ $query }}"</h1>
            <p class="text-muted">تم العثور على {{ $products->total() }} منتج</p>
        </div>
    </div>

    @if($products->count() > 0)
        <div class="row">
            @foreach($products as $product)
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
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $products->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-search fs-1 text-muted"></i>
            <h3 class="mt-3">لا توجد نتائج</h3>
            <p class="text-muted">لم نتمكن من العثور على منتجات تطابق بحثك</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary">
                <i class="bi bi-arrow-left"></i> تصفح جميع المنتجات
            </a>
        </div>
    @endif
</div>
@endsection