<!-- Products Form -->
<!-- File: resources/views/admin/products/form.blade.php -->

@extends('layouts.app')

@section('title', isset($product) ? 'تعديل المنتج' : 'إضافة منتج جديد')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">الرئيسية</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">لوحة الإدارة</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">المنتجات</a></li>
            <li class="breadcrumb-item active">{{ isset($product) ? 'تعديل' : 'إضافة' }}</li>
        </ol>
    </nav>

    <div class="card">
        <div class="card-header">
            <h1 class="card-title mb-0">{{ isset($product) ? 'تعديل المنتج' : 'إضافة منتج جديد' }}</h1>
        </div>
        <div class="card-body">
            <form method="POST" 
                  action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}" 
                  enctype="multipart/form-data">
                @csrf
                @isset($product)
                    @method('PUT')
                @endisset

                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label class="form-label">اسم المنتج <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name', $product->name ?? '') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">الوصف <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                      rows="4" required>{{ old('description', $product->description ?? '') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">السعر <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" name="price" step="0.01" min="0" 
                                               class="form-control @error('price') is-invalid @enderror" 
                                               value="{{ old('price', $product->price ?? '') }}" required>
                                        <span class="input-group-text">ر.س</span>
                                    </div>
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">الكمية <span class="text-danger">*</span></label>
                                    <input type="number" name="quantity" min="0" 
                                           class="form-control @error('quantity') is-invalid @enderror" 
                                           value="{{ old('quantity', $product->quantity ?? '') }}" required>
                                    @error('quantity')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">الفئة <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">اختر الفئة</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" 
                                            {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-3">
                            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1"
                                   {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}>
                            <label for="is_active" class="form-check-label">تفعيل المنتج</label>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">الصورة الرئيسية</label>
                            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" 
                                   accept="image/*">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            @if(isset($product) && $product->first_image)
                                <div class="mt-3">
                                    <img src="{{ Storage::url($product->first_image) }}" alt="{{ $product->name }}" 
                                         class="img-thumbnail" style="max-width: 200px;">
                                    <p class="small text-muted mt-1">الصورة الحالية</p>
                                </div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label class="form-label">صور إضافية</label>
                            <input type="file" name="images[]" class="form-control @error('images.*') is-invalid @enderror" 
                                   accept="image/*" multiple>
                            @error('images.*')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            @if(isset($product) && $product->images && is_array($product->images))
                                <div class="mt-3">
                                    <div class="row">
                                        @foreach($product->images as $image)
                                            <div class="col-6 mb-2">
                                                <img src="{{ Storage::url($image) }}" alt="{{ $product->name }}" 
                                                     class="img-thumbnail" style="width: 100%; height: 80px; object-fit: cover;">
                                            </div>
                                        @endforeach
                                    </div>
                                    <p class="small text-muted">الصور الحالية</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> {{ isset($product) ? 'تحديث المنتج' : 'حفظ المنتج' }}
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> إلغاء
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection