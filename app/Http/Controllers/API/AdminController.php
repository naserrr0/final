<?php

namespace App\Http\Controllers\API;


use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'users_count' => User::where('role', 'customer')->count(),
            'products_count' => Product::count(),
            'orders_count' => Order::count(),
            'categories_count' => Category::count(),
            'pending_orders' => Order::where('status', 'PENDING')->count(),
            'total_revenue' => Order::where('status', 'COMPLETED')->sum('total_amount'),
            
        ];

        return response()->json([
            'message' => 'تمت العملية بنجاح',
            'data' => $stats
        ]);
    }

    public function users(Request $request)
    {
        $users = User::where('role', 'customer')
            ->when($request->search, function($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
            })
            ->paginate(15);

        return response()->json([
            'message' => 'تمت العملية بنجاح',
            'data' => $users
        ]);
    }

    public function toggleUser(User $user)
    {
        if ($user->isAdmin()) {
            return response()->json([
                'message' => 'لا يمكن تعديل حالة المدير'
            ], 403);
        }

        $user->update(['is_active' => !$user->is_active]);

        return response()->json([
            'message' => $user->is_active ? 'تم تفعيل المستخدم' : 'تم إلغاء تفعيل المستخدم',
            'data' => $user
        ]);
    }

    public function orders(Request $request)
    {
        $orders = Order::with(['user', 'items.product'])
            ->when($request->status, function($query, $status) {
                $query->where('status', $status);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return response()->json([
            'message' => 'تمت العملية بنجاح',
            'data' => $orders
        ]);
    }
}