<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', ['products' => Product::count(), 'activeProducts' => Product::where('status', 'active')->count(), 'lowStock' => Product::whereColumn('stock_quantity', '<=', 'low_stock_threshold')->count(), 'customers' => User::where('role', 'customer')->count(), 'recentProducts' => Product::with('category')->latest()->limit(8)->get()]);
    }
}
