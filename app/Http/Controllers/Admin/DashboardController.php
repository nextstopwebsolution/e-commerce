<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $productCount = Product::count();
        $categoryCount = Category::count();
        $adminCount = Admin::count();
        $userCount = User::count();
        $orderCount = Order::count();
        
        $categories = Category::withCount('products')->get();
        
        $recentOrders = Order::with('user')->latest()->limit(10)->get();

        return view('admin.dashboard', compact(
            'productCount',
            'categoryCount',
            'adminCount',
            'userCount',
            'orderCount',
            'categories',
            'recentOrders'
        ));
    }
}
