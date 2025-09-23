<?php

namespace App\Http\Controllers\Web\Admin;



use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    /**
     * عرض قائمة الطلبات
     */
    public function index(Request $request)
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

        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(15);
        $orderStatuses = ['PENDING', 'PAID', 'CANCELLED', 'COMPLETED'];

        return view('admin.orders.index', compact('orders', 'orderStatuses'));
    }

    /**
     * عرض تفاصيل الطلب
     */
    public function show(Order $order)
    {
        $order->load(['user', 'items.product']);
        return view('admin.orders.show', compact('order'));
    }

    /**
     * تحديث حالة الطلب
     */
    public function updateStatus(Request $request, Order $order)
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

        // معالجة خاصة عند إلغاء الإلغاء - خصم الكميات من المخزون
        if ($oldStatus === 'CANCELLED' && $newStatus !== 'CANCELLED') {
            DB::transaction(function () use ($order) {
                foreach ($order->items as $item) {
                    $product = $item->product;
                    if ($product->quantity < $item->quantity) {
                        throw new \Exception("المنتج {$product->name} غير متوفر بالكمية المطلوبة");
                    }
                    $product->decrement('quantity', $item->quantity);
                }
            });
        }

        $order->update(['status' => $newStatus]);

        return back()->with('success', 'تم تحديث حالة الطلب بنجاح');
    }

    /**
     * حذف الطلب
     */
    public function destroy(Order $order)
    {
        // إرجاع الكميات للمخزون إذا لم يكن ملغياً
        if ($order->status !== 'CANCELLED') {
            DB::transaction(function () use ($order) {
                foreach ($order->items as $item) {
                    $item->product->increment('quantity', $item->quantity);
                }
            });
        }

        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', 'تم حذف الطلب بنجاح');
    }

    /**
     * طباعة الطلب
     */
    public function print(Order $order)
    {
        $order->load(['user', 'items.product']);
        return view('admin.orders.print', compact('order'));
    }

    /**
     * تصدير الطلبات
     */
    public function export(Request $request)
    {
        $query = Order::with(['user', 'items.product']);

        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->orderBy('created_at', 'desc')->get();

        return view('admin.orders.export', compact('orders'));
    }
}
