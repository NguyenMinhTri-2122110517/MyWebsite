<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Category;
use App\Models\Brand;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalCustomers = Customer::count();
        $totalCategories = Category::count();
        $totalBrands = Brand::count();
        $totalUsers = User::count();

        $latestProducts = Product::with(['category', 'brand'])
            ->latest()
            ->take(5)
            ->get();

        $latestOrders = Order::with('customer')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalOrders',
            'totalCustomers',
            'totalCategories',
            'totalBrands',
            'totalUsers',
            'latestProducts',
            'latestOrders'
        ));
    }
}