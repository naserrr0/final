<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

// class ProductController extends Controller
// namespace App\Http\Controllers\Web;

class ProductController extends Controller
{
    /**
     * عرض قائمة المنتجات
     */
   public function index(Request $request)

    {
        $query = Product::with('category')->where('is_active', true);

        // فلترة حسب الفئة
        if ($request->has('category') && $request->category) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        // البحث في المنتجات
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        // ترتيب المنتجات
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(12);
        $categories = Category::where('is_active', true)->get();

        return view('products.index', compact('products', 'categories'));
    }

    /**
     * عرض تفاصيل منتج محدد
     */
    public function show(Product $product)
    {
        // التأكد من أن المنتج مفعل
        if (!$product->is_active) {
            abort(404);
        }

        $product->load('category');

        // جلب منتجات مشابهة من نفس الفئة
        $relatedProducts = Product::with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->limit(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    /**
     * عرض منتجات فئة معينة
     */
    public function category(Category $category)
    {
        if (!$category->is_active) {
            abort(404);
        }

        $products = Product::with('category')
            ->where('category_id', $category->id)
            ->where('is_active', true)
            ->paginate(12);

        return view('products.category', compact('products', 'category'));
    }
}