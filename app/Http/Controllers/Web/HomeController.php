<?php

namespace App\Http\Controllers\Web;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * عرض الصفحة الرئيسية
     */
    public function index()
    {
        // جلب المنتجات المميزة (آخر 6 منتجات)
        $featuredProducts = Product::with('category')
            ->where('is_active', true)
            ->where('quantity', '>', 0)
            ->latest()
            ->limit(6)
            ->get();

        // جلب الفئات النشطة
        $categories = Category::where('is_active', true)
            ->withCount(['products' => function ($query) {
                $query->where('is_active', true);
            }])
            ->limit(8)
            ->get();

        // إحصائيات للصفحة الرئيسية
        $stats = [
            'products_count' => Product::where('is_active', true)->count(),
            'categories_count' => Category::where('is_active', true)->count(),
            'total_orders' => \App\Models\Order::count(),
        ];

        return view('home', compact('featuredProducts', 'categories', 'stats'));
    }

    /**
     * البحث العام في الموقع
     */
    public function search(Request $request)
    {
        $query = $request->get('q');

        if (empty($query)) {
            return redirect()->route('home')->with('error', 'يرجى إدخال كلمة البحث');
        }

        $products = Product::with('category')
            ->where('is_active', true)
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', '%' . $query . '%')
                  ->orWhere('description', 'like', '%' . $query . '%');
            })
            ->paginate(12);

        return view('search', compact('products', 'query'));
    }
}