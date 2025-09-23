
<!-- Categories Show -->
<!-- File: resources/views/admin/categories/show.blade.php -->

@extends('layouts.app')

@section('title', 'تفاصيل الفئة: ' . $category->name)

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">الرئيسية</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">لوحة الإدارة</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.categories.index') }}">الفئات</a></li>
            <li class="breadcrumb-item active">{{ $category->name }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>معلومات الفئة</h5>
                </div>
                <div class="card-body">
                    @if($category->image)
                        <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}" 
                             class="img-fluid mb-3 rounded">
                    @endif

                    <h3>{{ $category->name }}</h3>

                    @if($category->description)
                        <p class="text-muted">{{ $category->description }}</p>
                    @endif

                    <div class="mb-2">
                        <strong>الحالة:</strong>
                        @if($category->is_active)
                            <span class="badge bg-success">مفعل</span>
                        @else
                            <span class="badge bg-danger">معطل</span>
                        @endif
                    </div>

                    <div class="mb-2">
                        <strong>عدد المنتجات:</strong> {{ $category->products->count() }}
                    </div>

                    <div class="mb-2">
                        <strong>تاريخ الإنشاء:</strong> {{ $category->created_at->format('Y-m-d H:i') }}
                    </div>

                    <div class="mt-3">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-pencil"></i> تعديل
                        </a>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-right"></i> العودة للقائمة
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>منتجات الفئة</h5>
                </div>
                <div class="card-body">
                    @if($category->products->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>المنتج</th>
                                        <th>السعر</th>
                                        <th>المخزون</th>
                                        <th>الحالة</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($category->products as $product)
                                    <tr>
                                        <td>{{ $product->name }}</td>
                                        <td>{{ number_format($product->price, 2) }} ر.س</td>
                                        <td>{{ $product->quantity }}</td>
                                        <td>
                                            @if($product->is_active)
                                                <span class="badge bg-success">مفعل</span>
                                            @else
                                                <span class="badge bg-danger">معطل</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.products.show', $product) }}" class="btn btn-sm btn-outline-primary">
                                                عرض
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-box-seam fs-1"></i>
                            <p class="mt-2">لا توجد منتجات في هذه الفئة</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
