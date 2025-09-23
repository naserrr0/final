
<!-- Users Form -->
<!-- File: resources/views/admin/users/form.blade.php -->

@extends('layouts.app')

@section('title', isset($user) ? 'تعديل المستخدم' : 'إضافة مستخدم جديد')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">الرئيسية</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">لوحة الإدارة</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">المستخدمون</a></li>
            <li class="breadcrumb-item active">{{ isset($user) ? 'تعديل' : 'إضافة' }}</li>
        </ol>
    </nav>

    <div class="card">
        <div class="card-header">
            <h1 class="card-title mb-0">{{ isset($user) ? 'تعديل المستخدم' : 'إضافة مستخدم جديد' }}</h1>
        </div>
        <div class="card-body">
            <form method="POST" 
                  action="{{ isset($user) ? route('admin.users.update', $user) : route('admin.users.store') }}">
                @csrf
                @isset($user)
                    @method('PUT')
                @endisset

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">الاسم الكامل <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name', $user->name ?? '') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">البريد الإلكتروني <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email', $user->email ?? '') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">رقم الهاتف</label>
                            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                                   value="{{ old('phone', $user->phone ?? '') }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">كلمة المرور {{ isset($user) ? '' : ' *' }}</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                                   {{ isset($user) ? '' : 'required' }}>
                            @if(isset($user))
                                <div class="form-text">اتركها فارغة إذا كنت لا تريد تغييرها</div>
                            @endif
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">تأكيد كلمة المرور {{ isset($user) ? '' : ' *' }}</label>
                            <input type="password" name="password_confirmation" class="form-control" 
                                   {{ isset($user) ? '' : 'required' }}>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">الدور <span class="text-danger">*</span></label>
                            <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                                <option value="">اختر الدور</option>
                                <option value="customer" {{ old('role', $user->role ?? '') == 'customer' ? 'selected' : '' }}>عميل</option>
                                <option value="admin" {{ old('role', $user->role ?? '') == 'admin' ? 'selected' : '' }}>مدير</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">العنوان</label>
                    <textarea name="address" class="form-control @error('address') is-invalid @enderror" 
                              rows="3">{{ old('address', $user->address ?? '') }}</textarea>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1"
                           {{ old('is_active', $user->is_active ?? true) ? 'checked' : '' }}>
                    <label for="is_active" class="form-check-label">تفعيل المستخدم</label>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> {{ isset($user) ? 'تحديث المستخدم' : 'حفظ المستخدم' }}
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> إلغاء
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
