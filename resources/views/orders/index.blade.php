
<!-- File: resources/views/orders/index.blade.php -->
@extends('layouts.app')

@section('title', 'طلباتي')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">الرئيسية</a></li>
            <li class="breadcrumb-item active">طلباتي</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="bi bi-bag-check"></i> طلباتي</h1>
        <a href="{{ route('products.index') }}" class="btn btn-primary">
            <i class="bi bi-shop"></i> متابعة التسوق
        </a>
    </div>

    @if($orders->count() > 0)
        <div class="row">
            @foreach($orders as $order)
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">طلب رقم: {{ $order->order_code }}</h5>
                            <small class="text-muted">{{ $order->created_at->format('Y-m-d H:i') }}</small>
                        </div>
                        <div>
                            @if($order->status == 'PENDING')
                                <span class="badge bg-warning fs-6">قيد الانتظار</span>
                            @elseif($order->status == 'PAID')
                                <span class="badge bg-info fs-6">مدفوع</span>
                            @elseif($order->status == 'COMPLETED')
                                <span class="badge bg-success fs-6">مكتمل</span>
                            @elseif($order->status == 'CANCELLED')
                                <span class="badge bg-danger fs-6">ملغي</span>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h6>عناصر الطلب:</h6>
                                <div class="row">
                                    @foreach($order->items->take(3) as $item)
                                    <div class="col-md-4 mb-2">
                                        <div class="d-flex align-items-center">
                                            @if($item->product && $item->product->first_image)
                                                <img src="{{ Storage::url($item->product->first_image) }}" 
                                                     alt="{{ $item->product->name ?? 'منتج' }}" 
                                                     class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center" 
                                                     style="width: 40px; height: 40px;">
                                                    <i class="bi bi-image text-muted"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <small class="fw-bold">{{ $item->product->name ?? 'منتج محذوف' }}</small>
                                                <br><small class="text-muted">{{ $item->quantity }} × {{ number_format($item->price, 2) }} ر.س</small>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach

                                    @if($order->items->count() > 3)
                                        <div class="col-md-4">
                                            <div class="text-center">
                                                <span class="badge bg-secondary">+{{ $order->items->count() - 3 }} عنصر آخر</span>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4 text-end">
                                <div class="mb-2">
                                    <h5 class="text-primary">{{ number_format($order->total_amount, 2) }} ر.س</h5>
                                </div>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('orders.show', $order->order_code) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-eye"></i> عرض التفاصيل
                                    </a>
                                    @if($order->status == 'PENDING')
                                        <button type="button" class="btn btn-outline-danger btn-sm" 
                                                onclick="cancelOrder('{{ $order->order_code }}')">
                                            <i class="bi bi-x-circle"></i> إلغاء
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $orders->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-bag-x fs-1 text-muted"></i>
            <h3 class="mt-3">لا توجد طلبات</h3>
            <p class="text-muted">لم تقم بإنشاء أي طلبات بعد</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                <i class="bi bi-shop"></i> ابدأ التسوق الآن
            </a>
        </div>
    @endif
</div>

<!-- Cancel Order Modal -->
<div class="modal fade" id="cancelOrderModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">إلغاء الطلب</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>هل أنت متأكد من إلغاء هذا الطلب؟</p>
                <p class="text-warning"><small><i class="bi bi-exclamation-triangle"></i> سيتم إرجاع المنتجات إلى المخزون</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">تراجع</button>
                <form id="cancelOrderForm" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-danger">تأكيد الإلغاء</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function cancelOrder(orderCode) {
    const modal = new bootstrap.Modal(document.getElementById('cancelOrderModal'));
    const form = document.getElementById('cancelOrderForm');
    form.action = `/orders/${orderCode}/cancel`;
    modal.show();
}
</script>
@endsection