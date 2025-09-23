

<!-- Products Show -->
<!-- File: resources/views/admin/products/show.blade.php -->

@extends('layouts.app')

@section('title', 'تفاصيل المنتج: ' . $product->name)

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">الرئيسية</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">لوحة الإدارة</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">المنتجات</a></li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>صور المنتج</h5>
                </div>
                <div class="card-body">
                    @if($product->first_image)
                        <img src="{{ Storage::url($product->first_image) }}" alt="{{ $product->name }}" 
                             class="img-fluid mb-3 rounded">
                    @endif

                    @if($product->images && is_array($product->images) && count($product->images) > 0)
                        <div class="row">
                            @foreach($product->images as $image)
                                <div class="col-4 mb-2">
                                    <img src="{{ Storage::url($image) }}" alt="{{ $product->name }}" 
                                         class="img-thumbnail" style="width: 100%; height: 80px; object-fit: cover;">
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>معلومات المنتج</h5>
                </div>
                <div class="card-body">
                    <h3>{{ $product->name }}</h3>

                    <div class="mb-3">
                        <strong>الفئة:</strong>
                        @if($product->category)
                            <span class="badge bg-primary">{{ $product->category->name }}</span>
                        @else
                            <span class="text-muted">غير محدد</span>
                        @endif
                    </div>

                    <div class="mb-3">
                        <strong>السعر:</strong> {{ number_format($product->price, 2) }} ر.س
                    </div>

                    <div class="mb-3">
                        <strong>المخزون:</strong>
                        <span class="badge bg-{{ $product->quantity > 10 ? 'success' : ($product->quantity > 0 ? 'warning' : 'danger') }}">
                            {{ $product->quantity }}
                        </span>
                    </div>

                    <div class="mb-3">
                        <strong>الحالة:</strong>
                        @if($product->is_active)
                            <span class="badge bg-success">مفعل</span>
                        @else
                            <span class="badge bg-danger">معطل</span>
                        @endif
                    </div>

                    <div class="mb-3">
                        <strong>الوصف:</strong>
                        <p class="text-muted">{{ $product->description }}</p>
                    </div>

                    <div class="mb-3">
                        <strong>تاريخ الإنشاء:</strong> {{ $product->created_at->format('Y-m-d H:i') }}
                    </div>

                    <div class="mt-3">
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-pencil"></i> تعديل
                        </a>
                        <a href="{{ route('products.show', $product) }}" class="btn btn-info btn-sm" target="_blank">
                            <i class="bi bi-eye"></i> عرض في الموقع
                        </a>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-right"></i> العودة للقائمة
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
