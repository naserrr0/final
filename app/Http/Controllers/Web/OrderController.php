<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * إنشاء instance من Controller مع تطبيق middleware المصادقة
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('user.active');
    }

    /**
     * عرض قائمة طلبات المستخدم
     */
    public function index()
    {
        $user = Auth::user();
        $orders = $user->orders()
            ->with(['items.product'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * عرض تفاصيل طلب محدد
     */
    public function show(Order $order)
    {
        $user = Auth::user();

        // التحقق من أن الطلب يخص المستخدم الحالي أو المستخدم admin
        if ($order->user_id !== $user->id && !$user->isAdmin()) {
            abort(403, 'غير مصرح لك بعرض هذا الطلب');
        }

        $order->load(['items.product', 'user']);

        return view('orders.show', compact('order'));
    }

    /**
     * عرض صفحة إنشاء طلب جديد (checkout)
     */
    public function create()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'سلتك فارغة!');
        }

        $user = Auth::user();
        $cartItems = [];
        $total = 0;

        // جلب تفاصيل المنتجات في السلة
        foreach ($cart as $id => $details) {
            $product = Product::find($id);
            if ($product && $product->is_active) {
                $subtotal = $product->price * $details['quantity'];
                $total += $subtotal;

                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $details['quantity'],
                    'subtotal' => $subtotal,
                ];
            }
        }

        if (empty($cartItems)) {
            return redirect()->route('cart.index')->with('error', 'لا توجد منتجات صالحة في السلة');
        }

        return view('orders.create', compact('cartItems', 'total', 'user'));
    }

    /**
     * إنشاء طلب جديد من السلة
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        // التحقق من تفعيل المستخدم
        if (!$user->is_active) {
            return back()->with('error', 'حسابك غير مفعل. يرجى التواصل مع الإدارة');
        }

        // جلب السلة من الجلسة
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'سلتك فارغة!');
        }

        // التحقق من بيانات العنوان
        $request->validate([
            'city' => 'required|string|max:255',
            'street' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'notes' => 'nullable|string|max:500',
        ], [
            'city.required' => 'المدينة مطلوبة',
            'street.required' => 'عنوان الشارع مطلوب',
            'phone.required' => 'رقم الهاتف مطلوب',
        ]);

        try {
            DB::beginTransaction();

            $totalAmount = 0;
            $orderItems = [];

            // معالجة عناصر السلة
            foreach ($cart as $id => $details) {
                $product = Product::findOrFail($id);

                // التحقق من أن المنتج مفعل ومتوفر
                if (!$product->is_active) {
                    return back()->with('error', 'المنتج غير متوفر: ' . $product->name);
                }

                if ($product->quantity < $details['quantity']) {
                    return back()->with('error', 'الكمية المطلوبة غير متوفرة للمنتج: ' . $product->name . ' (متوفر: ' . $product->quantity . ')');
                }

                $subtotal = $product->price * $details['quantity'];
                $totalAmount += $subtotal;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $details['quantity'],
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ];

                // تقليل الكمية من المخزون
                $product->decrement('quantity', $details['quantity']);
            }

            // إنشاء الطلب
            $order = Order::create([
                'order_code' => 'ORD-' . Str::upper(Str::random(10)),
                'user_id' => $user->id,
                'total_amount' => $totalAmount,
                'status' => 'PENDING',
                'shipping_address' => [
                    'city' => $request->city,
                    'street' => $request->street,
                    'name' => $user->name,
                    'phone' => $request->phone,
                ],
                'notes' => $request->notes,
            ]);

            // إنشاء عناصر الطلب
            foreach ($orderItems as $item) {
                $order->items()->create($item);
            }

            DB::commit();

            // مسح السلة من الجلسة
            session()->forget('cart');

            return redirect()
                ->route('orders.show', ['order' => $order->order_code])
                ->with('success', 'تم إنشاء طلبك بنجاح! رقم الطلب: ' . $order->order_code);

        } catch (\Exception $e) {
            DB::rollback();

            // تسجيل الخطأ في اللوج
            \Illuminate\Support\Facades\Log::error('Order creation failed: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'cart' => $cart,
                'error' => $e->getTraceAsString()
            ]);

            return back()->with('error', 'حدث خطأ أثناء إنشاء الطلب. يرجى المحاولة مرة أخرى.');
        }
    }

    /**
     * إلغاء طلب (إذا كان في حالة PENDING)
     */
    public function cancel(Order $order)
    {
        $user = Auth::user();

        // التحقق من ملكية الطلب
        if ($order->user_id !== $user->id) {
            abort(403, 'غير مصرح لك بإلغاء هذا الطلب');
        }

        // التحقق من أن الطلب قابل للإلغاء
        if ($order->status !== 'PENDING') {
            return back()->with('error', 'لا يمكن إلغاء هذا الطلب في حالته الحالية');
        }

        try {
            DB::beginTransaction();

            // إرجاع الكميات للمخزون
            foreach ($order->items as $item) {
                $item->product->increment('quantity', $item->quantity);
            }

            // تحديث حالة الطلب
            $order->update(['status' => 'CANCELLED']);

            DB::commit();

            return back()->with('success', 'تم إلغاء الطلب بنجاح');

        } catch (\Exception $e) {
            DB::rollback();

            \Illuminate\Support\Facades\Log::error('Order cancellation failed: ' . $e->getMessage(), [
                'order_id' => $order->id,
                'user_id' => $user->id,
            ]);

            return back()->with('error', 'حدث خطأ أثناء إلغاء الطلب');
        }
    }
}