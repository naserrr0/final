<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * عرض سلة التسوق
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        $cartItems = [];
        $total = 0;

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

        return view('cart.index', compact('cartItems', 'total'));
    }

    /**
     * إضافة منتج إلى السلة
     */
    public function add(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        if (!$product->is_active) {
            return back()->with('error', 'هذا المنتج غير متوفر');
        }

        $quantity = $request->quantity;

        if ($product->quantity < $quantity) {
            return back()->with('error', 'الكمية المطلوبة غير متوفرة. متوفر: ' . $product->quantity);
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $newQuantity = $cart[$product->id]['quantity'] + $quantity;

            if ($product->quantity < $newQuantity) {
                return back()->with('error', 'الكمية المطلوبة تتجاوز المتوفر في المخزن');
            }

            $cart[$product->id]['quantity'] = $newQuantity;
        } else {
            $cart[$product->id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'image' => $product->first_image,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', 'تم إضافة المنتج إلى السلة بنجاح');
    }

    /**
     * تحديث كمية منتج في السلة
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = session()->get('cart', []);

        if (!isset($cart[$product->id])) {
            return back()->with('error', 'المنتج غير موجود في السلة');
        }

        $quantity = $request->quantity;

        if ($product->quantity < $quantity) {
            return back()->with('error', 'الكمية المطلوبة غير متوفرة. متوفر: ' . $product->quantity);
        }

        $cart[$product->id]['quantity'] = $quantity;
        session()->put('cart', $cart);

        return back()->with('success', 'تم تحديث الكمية بنجاح');
    }

    /**
     * حذف منتج من السلة
     */
    public function remove(Product $product)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            unset($cart[$product->id]);
            session()->put('cart', $cart);

            return back()->with('success', 'تم حذف المنتج من السلة');
        }

        return back()->with('error', 'المنتج غير موجود في السلة');
    }

    /**
     * مسح السلة بالكامل
     */
    public function clear()
    {
        session()->forget('cart');
        return back()->with('success', 'تم مسح السلة بالكامل');
    }

    /**
     * عدد العناصر في السلة (للاستخدام في AJAX)
     */
    public function count()
    {
        $cart = session()->get('cart', []);
        $count = array_sum(array_column($cart, 'quantity'));

        return response()->json(['count' => $count]);
    }
}