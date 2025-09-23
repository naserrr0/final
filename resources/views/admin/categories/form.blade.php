
<!-- Categories Form -->
<!-- File: resources/views/admin/categories/form.blade.php -->

@extends('layouts.app')

@section('title', isset($category) ? 'تعديل الفئة' : 'إضافة فئة جديدة')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">الرئيسية</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">لوحة الإدارة</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.categories.index') }}">الفئات</a></li>
            <li class="breadcrumb-item active">{{ isset($category) ? 'تعديل' : 'إضافة' }}</li>
        </ol>
    </nav>

    <div class="card">
        <div class="card-header">
            <h1 class="card-title mb-0">{{ isset($category) ? 'تعديل الفئة' : 'إضافة فئة جديدة' }}</h1>
        </div>
        <div class="card-body">
            <form method="POST" 
                  action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}" 
                  enctype="multipart/form-data">
                @csrf
                @isset($category)
                    @method('PUT')
                @endisset

                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label class="form-label">اسم الفئة <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name', $category->name ?? '') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">الوصف</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                      rows="4">{{ old('description', $category->description ?? '') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-3">
                            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1"
                                   {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }}>
                            <label for="is_active" class="form-check-label">تفعيل الفئة</label>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">صورة الفئة</label>
                            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" 
                                   accept="image/*">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            @if(isset($category) && $category->image)
                                <div class="mt-3">
                                    <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}" 
                                         class="img-thumbnail" style="max-width: 200px;">
                                    <p class="small text-muted mt-1">الصورة الحالية</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> {{ isset($category) ? 'تحديث الفئة' : 'حفظ الفئة' }}
                    </button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> إلغاء
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
