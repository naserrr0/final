@extends('layouts.app')

@section('title', 'تغيير كلمة المرور')

@section('content')
<div class="container py-5">
  <h1>تغيير كلمة المرور</h1>

  <form method="POST" action="{{ route('password.store') }}">
    @csrf

    <!-- Password Reset Token -->
    <input type="hidden" name="token" value="{{ request()->route('token') }}">

    <!-- Email Address -->
    <div class="mb-3">
      <label class="form-label">البريد الإلكتروني</label>
      <input 
        type="email" 
        name="email" 
        value="{{ old('email', request()->email) }}" 
        readonly 
        class="form-control @error('email') is-invalid @enderror" 
        required 
        autofocus
      >
      @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>

    <!-- Password -->
    <div class="mb-3">
      <label class="form-label">كلمة المرور الجديدة</label>
      <input 
        type="password" 
        name="password" 
        class="form-control @error('password') is-invalid @enderror" 
        required 
        autocomplete="new-password"
      >
      @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>

    <!-- Confirm Password -->
    <div class="mb-3">
      <label class="form-label">تأكيد كلمة المرور</label>
      <input 
        type="password" 
        name="password_confirmation" 
        class="form-control @error('password_confirmation') is-invalid @enderror" 
        required 
        autocomplete="new-password"
      >
      @error('password_confirmation')
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>

    <button type="submit" class="btn btn-primary">تحديث كلمة المرور</button>
  </form>
</div>
@endsection