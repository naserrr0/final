
<!-- resources/views/admin/users.blade.php -->
@extends('layouts.app')

@section('title', 'إدارة المستخدمين')
@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">الرئيسية</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">لوحة الإدارة</a></li>
            <li class="breadcrumb-item active">المستخدمون</li>
        </ol>
    </nav>

    <h1 class="mb-4">إدارة المستخدمين</h1>

    <form method="GET" class="mb-4">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">بحث بالاسم أو البريد</label>
                <input type="text" name="search" class="form-control" placeholder="بحث..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">الحالة</label>
                <select name="status" class="form-select">
                    <option value="">جميع الحالات</option>
                    <option value="1" @selected(request('status') == '1')>مفعل</option>
                    <option value="0" @selected(request('status') == '0')>معطل</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> بحث</button>
            </div>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>اسم المستخدم</th>
                    <th>البريد الإلكتروني</th>
                    <th>الحالة</th>
                    <th>عدد الطلبات</th>
                    <th>تاريخ التسجيل</th>
                    <th>إجراء</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @if($user->is_active)
                            <span class="badge bg-success">مفعل</span>
                        @else
                            <span class="badge bg-danger">معطل</span>
                        @endif
                    </td>
                    <td>{{ $user->orders_count }}</td>
                    <td>{{ $user->created_at->format('Y-m-d') }}</td>
                    <td>
                        @if(!$user->isAdmin())
                        <form action="{{ route('admin.users.toggle', $user) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm {{ $user->is_active ? 'btn-warning' : 'btn-success' }}">
                                {{ $user->is_active ? 'تعطيل' : 'تفعيل' }}
                            </button>
                        </form>
                        @else
                        <span class="text-muted">مدير</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $users->links() }}
    </div>
</div>
@endsection
