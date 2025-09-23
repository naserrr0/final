<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * عرض لوحة التحكم الرئيسية
     */
    public function index()
    {
        // الإحصائيات الأساسية
        $stats = [
            'users_count' => User::where('role', 'customer')->count(),
            'products_count' => Product::count(),
            'categories_count' => Category::count(),
            'orders_count' => Order::count(),
            'pending_orders' => Order::where('status', 'PENDING')->count(),
            'completed_orders' => Order::where('status', 'COMPLETED')->count(),
            'total_revenue' => Order::where('status', 'COMPLETED')->sum('total_amount'),
            'low_stock_products' => Product::where('quantity', '<', 10)->count(),
        ];

        // آخر الطلبات
        $recentOrders = Order::with(['user', 'items.product'])
            ->latest()
            ->limit(5)
            ->get();

        // أكثر المنتجات مبيعاً — ✅ تم الإصلاح هنا
        $topProducts = Product::with('category')
            ->select([
                'products.id',
                'products.name',
                'products.price',
                'products.image',
                'products.slug',
                'products.quantity',
                DB::raw('SUM(order_items.quantity) as total_sold')
            ])
            ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
            ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'COMPLETED')
            ->groupBy(
                'products.id',
                'products.name',
                'products.price',
                'products.image',
                'products.slug',
                'products.quantity'
            )
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        // المنتجات المنخفضة المخزون
        $lowStockProducts = Product::with('category')
            ->where('quantity', '<', 10)
            ->orderBy('quantity', 'asc')
            ->limit(5)
            ->get();

        // إحصائيات المبيعات الشهرية (آخر 6 أشهر)
        $salesData = Order::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('COUNT(*) as orders_count'),
                DB::raw('SUM(total_amount) as total_amount')
            )
            ->where('status', 'COMPLETED')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentOrders',
            'topProducts',
            'lowStockProducts',
            'salesData'
        ));
    }

    /**
     * عرض إدارة المستخدمين
     */
    public function users(Request $request)
    {
        $query = User::where('role', 'customer');

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->has('status') && $request->status !== '') {
            $query->where('is_active', $request->status);
        }

        $users = $query->withCount('orders')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.users', compact('users'));
    }

    /**
     * تفعيل/إلغاء تفعيل مستخدم
     */
    public function toggleUser(User $user)
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'لا يمكن تعديل حالة المدير');
        }

        $user->update(['is_active' => !$user->is_active]);

        $message = $user->is_active ? 'تم تفعيل المستخدم بنجاح' : 'تم إلغاء تفعيل المستخدم بنجاح';

        return back()->with('success', $message);
    }

    /**
     * عرض إدارة الطلبات
     */
    public function orders(Request $request)
    {
        $query = Order::with(['user', 'items.product']);

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                               ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $orders = $query->orderBy('created_at', 'desc')
            ->paginate(15);

        $orderStatuses = ['PENDING', 'PAID', 'CANCELLED', 'COMPLETED'];

        return view('admin.orders', compact('orders', 'orderStatuses'));
    }

    /**
     * تحديث حالة الطلب
     */
    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:PENDING,PAID,CANCELLED,COMPLETED',
        ]);

        $oldStatus = $order->status;
        $newStatus = $request->status;

        // معالجة خاصة عند الإلغاء - إرجاع الكميات للمخزون
        if ($newStatus === 'CANCELLED' && $oldStatus !== 'CANCELLED') {
            DB::transaction(function () use ($order) {
                foreach ($order->items as $item) {
                    $item->product->increment('quantity', $item->quantity);
                }
            });
        }

        $order->update(['status' => $newStatus]);

        return back()->with('success', 'تم تحديث حالة الطلب بنجاح');
    }
}