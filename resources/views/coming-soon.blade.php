@extends('layouts.app')
@section('title','قيد الإضافة قريباً')
@section('content')
<div class="container py-5 text-center">
    <i class="bi bi-tools text-warning" style="font-size:4rem"></i>
    <h1 class="mt-4">هذه الصفحة قيد الإضافة قريباً</h1>
    <p class="text-muted">نحن نعمل على توفير هذه الميزة في أقرب وقت.</p>
    <a href="{{ route('home') }}" class="btn btn-primary mt-3">العودة للرئيسية</a>
</div>
@endsection
