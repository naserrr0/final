@extends('layouts.app')
@section('title','استعادة كلمة المرور')
@section('content')
<div class="container py-5">
  <h1>استعادة كلمة المرور</h1>
  @if(session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
  @endif
  <form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div class="mb-3">
      <label class="form-label">البريد الإلكتروني</label>
      <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" required>
      @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <button class="btn btn-primary">إرسال رابط الاستعادة</button>
  </form>
</div>
@endsection
