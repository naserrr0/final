<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()->orders()
            ->with(['items.product'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return response()->json([
            'message' => 'تمت العملية بنجاح',
            'data' => $orders
        ]);
    }

    public function show(Request $request, Order $order)
    {
        // التأكد من أن الطلب يخص المستخدم الحالي أو المستخدم admin
        if ($order->user_id !== $request->user()->id && !$request->user()->isAdmin()) {
            return response()->json([
                'message' => 'غير مصرح لك بعرض هذا الطلب'
            ], 403);
        }

        $order->load(['items.product', 'user']);

        return response()->json([
            'message' => 'تمت العملية بنجاح',
            'data' => $order
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'address' => 'required|array',
            'address.city' => 'required|string',
            'address.street' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'خطأ في التحقق',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $totalAmount = 0;
            $orderItems = [];

            // التحقق من المنتجات والكميات
            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);

                if (!$product->isInStock() || $product->quantity < $item['qty']) {
                    return response()->json([
                        'message' => 'الكمية المطلوبة غير متوفرة للمنتج: ' . $product->name
                    ], 400);
                }

                $subtotal = $product->price * $item['qty'];
                $totalAmount += $subtotal;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['qty'],
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ];

                // تقليل الكمية من المخزون
                $product->decrement('quantity', $item['qty']);
            }

            // إنشاء الطلب
            $order = Order::create([
                'order_code' => 'ORD-' . Str::upper(Str::random(10)),
                'user_id' => $request->user()->id,
                'total_amount' => $totalAmount,
                'shipping_address' => $request->address,
            ]);

            // إنشاء عناصر الطلب
            foreach ($orderItems as $item) {
                $order->items()->create($item);
            }

            DB::commit();

            $order->load(['items.product']);

            return response()->json([
                'message' => 'تم إنشاء الطلب بنجاح',
                'data' => $order
            ], 201);

        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'message' => 'حدث خطأ أثناء إنشاء الطلب'
            ], 500);
        }
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:PENDING,PAID,CANCELLED,COMPLETED',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'خطأ في التحقق',
                'errors' => $validator->errors()
            ], 422);
        }

        $order->update(['status' => $request->status]);

        return response()->json([
            'message' => 'تم تحديث حالة الطلب بنجاح',
            'data' => $order
        ]);
    }
}