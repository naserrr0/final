
<!-- resources/views/admin/dashboard.blade.php -->
@extends('layouts.app')

@section('title', 'لوحة الإدارة الرئيسية')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">الرئيسية</a></li>
            <li class="breadcrumb-item active">لوحة الإدارة</li>
        </ol>
    </nav>

    <h1 class="mb-4">لوحة الإدارة</h1>

 <!-- إحصائيات عامة - قابلة للنقر -->
<div class="row mb-4">
    <div class="col-md-3">
        <a href="{{ route('admin.users.index') }}" class="text-decoration-none">
            <div class="card text-bg-primary shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="bi bi-people fs-1"></i>
                    <h3 class="mt-2">{{ $stats['users_count'] }}</h3>
                    <span>العملاء</span>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('admin.products.index') }}" class="text-decoration-none">
            <div class="card text-bg-info shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="bi bi-box-seam fs-1"></i>
                    <h3 class="mt-2">{{ $stats['products_count'] }}</h3>
                    <span>المنتجات</span>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('admin.categories.index') }}" class="text-decoration-none">
            <div class="card text-bg-success shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="bi bi-grid fs-1"></i>
                    <h3 class="mt-2">{{ $stats['categories_count'] }}</h3>
                    <span>الفئات</span>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{ route('admin.orders.index') }}" class="text-decoration-none">
            <div class="card text-bg-warning shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="bi bi-receipt fs-1"></i>
                    <h3 class="mt-2">{{ $stats['orders_count'] }}</h3>
                    <span>كل الطلبات</span>
                </div>
            </div>
        </a>
    </div>
</div>
    <!-- إحصائيات إضافية -->
    <div class="row mb-5">
        <div class="col-md-4 mb-3">
            <div class="card border-danger">
                <div class="card-header bg-danger text-white">طلبات قيد الانتظار</div>
                <div class="card-body text-center">
                    <h4>{{ $stats['pending_orders'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-success">
                <div class="card-header bg-success text-white">طلبات مكتملة</div>
                <div class="card-body text-center">
                    <h4>{{ $stats['completed_orders'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-primary">
                <div class="card-header bg-primary text-white">إجمالي الإيرادات</div>
                <div class="card-body text-center">
                    <h4>{{ number_format($stats['total_revenue'], 2) }} ر.س</h4>
                </div>
            </div>
        </div>
    </div>
    <!-- جدول أكثر المنتجات مبيعاً -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header">أكثر المنتجات مبيعاً</div>
                <div class="card-body p-0">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>اسم المنتج</th>
                                <th>الفئة</th>
                                <th>الكمية المباعة</th>
                                <th>المخزون المتبقي</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topProducts as $product)
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->category->name ?? '-' }}</td>
                                <td>{{ $product->total_sold }}</td>
                                <td>{{ $product->quantity }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- جدول المنتجات منخفضة المخزون -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header">منتجات منخفضة المخزون</div>
                <div class="card-body p-0">
                    <table class="table table-warning mb-0">
                        <thead>
                            <tr>
                                <th>اسم المنتج</th>
                                <th>الفئة</th>
                                <th>المخزون المتبقي</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lowStockProducts as $product)
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->category->name ?? '-' }}</td>
                                <td>{{ $product->quantity }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- الطلبات الأخيرة -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header">آخر الطلبات</div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>رقم الطلب</th>
                                <th>العميل</th>
                                <th>الحالة</th>
                                <th>الإجمالي</th>
                                <th>تاريخ الإنشاء</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                            <tr>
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
                                <td>{{ number_format($order->total_amount, 2) }} ر.س</td>
                                <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- رسم بياني مبسط (مبيعات الأشهر) -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header">إحصائيات المبيعات (آخر 6 أشهر)</div>
                <div class="card-body">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesData = @json($salesData);
    const months = salesData.map(item => `${item.year}-${String(item.month).padStart(2, '0')}`);
    const amounts = salesData.map(item => item.total_amount);
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: 'إجمالي المبيعات',
                data: amounts,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13,110,253,0.08)',
                tension: 0.4
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    title: { display: true, text: 'إجمالي المبيعات (ر.س)' }
                },
                x: { title: { display: true, text: 'الشهر' } }
            }
        }
    })
</script>
@endsection
