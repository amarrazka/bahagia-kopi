<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'categories' => Category::count(),
            'menus' => Menu::count(),
            'customers' => Customer::count(),
            'orders' => Order::count(),
            'active_orders' => Order::whereIn('status', ['pending', 'preparing'])->count(),
            'revenue' => Order::where('status', 'completed')->sum('total_price'),
        ];

        $recentOrders = Order::with(['customer', 'user'])
            ->latest()
            ->take(5)
            ->get();

        $lowStockMenus = Menu::with('category')
            ->where('stock', '<=', 20)
            ->orderBy('stock')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'lowStockMenus'));
    }
}
