
@extends('layouts.app')

@section('title', 'تفاصيل الطلب: ' . $order->order_code)

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">الرئيسية</a></li>
            <li class="breadcrumb-item"><a href="{{ route('orders.index') }}">طلباتي</a></li>
            <li class="breadcrumb-item active">{{ $order->order_code }}</li>
        </ol>
    </nav>

    <div class="row">
        <!-- معلومات الطلب الرئيسية -->
        <div class="col-lg-8">
            <!-- رأس الطلب -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-1">طلب رقم: {{ $order->order_code }}</h4>
                        <small class="text-muted">تم الإنشاء في: {{ $order->created_at->format('Y-m-d H:i A') }}</small>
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
            </div>

            <!-- عناصر الطلب -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-box-seam"></i> عناصر الطلب ({{ $order->items->count() }} عنصر)</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>المنتج</th>
                                    <th>السعر</th>
                                    <th>الكمية</th>
                                    <th>المجموع</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($item->product && $item->product->first_image)
                                                <img src="{{ Storage::url($item->product->first_image) }}" 
                                                     alt="{{ $item->product->name }}" 
                                                     class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" 
                                                     style="width: 50px; height: 50px;">
                                                    <i class="bi bi-image text-muted"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <h6 class="mb-0">{{ $item->product->name ?? 'منتج محذوف' }}</h6>
                                                @if($item->product && $item->product->category)
                                                    <small class="text-muted">{{ $item->product->category->name }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ number_format($item->price, 2) }} ر.س</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td><strong>{{ number_format($item->subtotal, 2) }} ر.س</strong></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- عنوان التوصيل -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-geo-alt"></i> عنوان التوصيل</h5>
                </div>
                <div class="card-body">
                    @if(is_array($order->shipping_address))
                        <div class="row">
                            <div class="col-md-6">
                                <strong>الاسم:</strong> {{ $order->shipping_address['name'] ?? $order->user->name }}<br>
                                <strong>الهاتف:</strong> {{ $order->shipping_address['phone'] ?? 'غير محدد' }}
                            </div>
                            <div class="col-md-6">
                                <strong>المدينة:</strong> {{ $order->shipping_address['city'] ?? 'غير محدد' }}<br>
                                <strong>العنوان:</strong> {{ $order->shipping_address['street'] ?? 'غير محدد' }}
                            </div>
                        </div>
                    @else
                        <p>{{ $order->shipping_address }}</p>
                    @endif

                    @if($order->notes)
                        <hr>
                        <strong>ملاحظات:</strong>
                        <p class="text-muted mb-0">{{ $order->notes }}</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- ملخص الطلب -->
        <div class="col-lg-4">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-receipt"></i> ملخص الطلب</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>المجموع الفرعي:</span>
                        <span>{{ number_format($order->total_amount, 2) }} ر.س</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>الشحن:</span>
                        <span class="text-success">مجاني</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>الضريبة:</span>
                        <span>0.00 ر.س</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <strong>المجموع الكلي:</strong>
                        <strong class="text-primary">{{ number_format($order->total_amount, 2) }} ر.س</strong>
                    </div>

                    <!-- معلومات الدفع -->
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        <strong>طريقة الدفع:</strong> الدفع عند الاستلام
                    </div>

                    <!-- أزرار العمل -->
                    <div class="d-grid gap-2">
                        @if($order->status == 'PENDING')
                            <button type="button" class="btn btn-outline-danger" 
                                    onclick="cancelOrder('{{ $order->order_code }}')">
                                <i class="bi bi-x-circle"></i> إلغاء الطلب
                            </button>
                        @endif

                        <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-right"></i> العودة للطلبات
                        </a>

                        <button class="btn btn-outline-primary" onclick="window.print()">
                            <i class="bi bi-printer"></i> طباعة
                        </button>
                    </div>
                </div>
            </div>

            <!-- حالة الطلب -->
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="mb-0">تتبع الطلب</h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item {{ $order->status == 'PENDING' ? 'active' : 'completed' }}">
                            <i class="bi bi-clock"></i>
                            <div>
                                <strong>تم استلام الطلب</strong>
                                <small class="text-muted d-block">{{ $order->created_at->format('Y-m-d H:i') }}</small>
                            </div>
                        </div>

                        @if(in_array($order->status, ['PAID', 'COMPLETED']))
                        <div class="timeline-item {{ $order->status == 'PAID' ? 'active' : 'completed' }}">
                            <i class="bi bi-check-circle"></i>
                            <div>
                                <strong>تم تأكيد الطلب</strong>
                                <small class="text-muted d-block">تم التأكيد</small>
                            </div>
                        </div>
                        @endif

                        @if($order->status == 'COMPLETED')
                        <div class="timeline-item completed">
                            <i class="bi bi-truck"></i>
                            <div>
                                <strong>تم التوصيل</strong>
                                <small class="text-muted d-block">تم التوصيل بنجاح</small>
                            </div>
                        </div>
                        @endif

                        @if($order->status == 'CANCELLED')
                        <div class="timeline-item cancelled">
                            <i class="bi bi-x-circle"></i>
                            <div>
                                <strong>تم إلغاء الطلب</strong>
                                <small class="text-muted d-block">تم الإلغاء</small>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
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

@section('styles')
<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline-item {
    position: relative;
    padding-bottom: 20px;
    border-left: 2px solid #e9ecef;
}

.timeline-item:last-child {
    border-left: none;
}

.timeline-item i {
    position: absolute;
    left: -10px;
    top: 0;
    background: white;
    border: 2px solid #e9ecef;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
}

.timeline-item.completed i {
    background: #28a745;
    color: white;
    border-color: #28a745;
}

.timeline-item.active i {
    background: #007bff;
    color: white;
    border-color: #007bff;
}

.timeline-item.cancelled i {
    background: #dc3545;
    color: white;
    border-color: #dc3545;
}

.timeline-item div {
    margin-left: 20px;
}

@media print {
    .btn, .breadcrumb, nav {
        display: none !important;
    }
}
</style>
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
