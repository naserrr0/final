
<!-- resources/views/admin/orders.blade.php -->
@extends('layouts.app')

@section('title', 'إدارة الطلبات')
@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">الرئيسية</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">لوحة الإدارة</a></li>
            <li class="breadcrumb-item active">الطلبات</li>
        </ol>
    </nav>

    <h1 class="mb-4">إدارة الطلبات</h1>
    <form method="GET" class="mb-4">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">بحث (رقم الطلب أو اسم العميل)</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="بحث ...">
            </div>
            <div class="col-md-3">
                <label class="form-label">الحالة</label>
                <select name="status" class="form-select">
                    <option value="">جميع الحالات</option>
                    @foreach($orderStatuses as $status)
                        <option value="{{ $status }}" @selected(request('status') == $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100" type="submit"><i class="bi bi-search"></i> بحث</button>
            </div>
        </div>
    </form>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>رقم الطلب</th>
                    <th>العميل</th>
                    <th>الحالة</th>
                    <th>المجموع</th>
                    <th>تاريخ الإنشاء</th>
                    <th>تفاصيل</th>
                    <th>تحديث الحالة</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->order_code }}</td>
                    <td>{{ $order->user->name ?? '-' }}</td>
                    <td>
                        @if($order->status == 'PENDING')
                        <span class="badge bg-warning">قيد الانتظار</span>
                        @elseif($order->status == 'COMPLETED')
                        <span class="badge bg-success">مكتمل</span>
                        @elseif($order->status == 'PAID')
                        <span class="badge bg-info">مدفوع</span>
                        @elseif($order->status == 'CANCELLED')
                        <span class="badge bg-danger">ملغي</span>
                        @endif
                    </td>
                    <td>{{ number_format($order->total_amount, 2) }}</td>
                    <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                    <td>
                        <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#orderDetailsModal{{ $order->id }}">عرض</button>
                        <!-- Modal for details -->
                        <div class="modal fade" id="orderDetailsModal{{ $order->id }}" tabindex="-1">
                          <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                              <div class="modal-header">
                                <h5 class="modal-title">تفاصيل الطلب #{{ $order->order_code }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                              </div>
                              <div class="modal-body">
                                    <div class="mb-3">
                                        <strong>العميل:</strong> {{ $order->user->name ?? '-' }}<br>
                                        <strong>العنوان:</strong> {{ is_array($order->shipping_address) ? implode(' - ', $order->shipping_address) : $order->shipping_address }}
                                    </div>
                                    <table class="table">
                                        <thead><tr><th>المنتج</th><th>الكمية</th><th>السعر</th><th>المجموع</th></tr></thead>
                                        <tbody>
                                        @foreach($order->items as $item)
                                          <tr>
                                            <td>{{ $item->product->name ?? '-' }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>{{ number_format($item->price, 2) }}</td>
                                            <td>{{ number_format($item->subtotal, 2) }}</td>
                                          </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                              </div>
                            </div>
                          </div>
                        </div>
                    </td>
                    <td>
                        <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-select form-select-sm mb-2">
                                @foreach($orderStatuses as $status)
                                    <option value="{{ $status }}" {{ $order->status == $status ? 'selected' : '' }}>{{ $status }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-sm btn-outline-success">تحديث</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $orders->withQueryString()->links() }}
    </div>
</div>
@endsection
