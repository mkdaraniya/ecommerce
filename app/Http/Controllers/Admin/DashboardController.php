<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Vendor;
use App\Models\Payment;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_orders' => Order::count(),
            'total_revenue' => Order::completed()->sum('total'),
            'total_products' => Product::count(),
            'total_vendors' => Vendor::active()->count(),
            'total_customers' => User::whereHas('roles', fn($q) => $q->where('slug', 'customer'))->count(),
            'pending_orders' => Order::pending()->count(),
            'pending_vendors' => Vendor::pending()->count(),
            'low_stock_products' => Product::where('track_inventory', true)->whereColumn('stock_quantity', '<=', 'low_stock_threshold')->count(),
        ];

        $recentOrders = Order::with(['user', 'vendor'])->latest()->take(10)->get();
        $monthlyRevenue = Order::completed()
            ->where('created_at', '>=', now()->subMonths(6))
            ->selectRaw('SUM(total) as total, MONTH(created_at) as month, YEAR(created_at) as year')
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        return view('admin.dashboard.index', compact('stats', 'recentOrders', 'monthlyRevenue'));
    }
}
