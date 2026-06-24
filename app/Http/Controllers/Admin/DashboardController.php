<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Vendor;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $totalUsers = User::count();
        $newUsersToday = User::whereDate('created_at', $today)->count();

        $activeVendors = Vendor::active()->count();
        $pendingVendors = Vendor::pending()->count();

        $totalProducts = Product::count();
        $activeProducts = Product::where('status', 'active')->count();

        $totalOrders = Order::count();
        $pendingOrders = Order::pending()->count();

        $totalRevenue = Order::whereNotIn('status', ['cancelled', 'refunded', 'failed'])->sum('total');
        $revenueToday = Order::whereNotIn('status', ['cancelled', 'refunded', 'failed'])
            ->whereDate('created_at', $today)
            ->sum('total');

        $stats = [
            'total_users' => $totalUsers,
            'new_users_today' => $newUsersToday,
            'total_orders' => $totalOrders,
            'total_revenue' => $totalRevenue,
            'revenue_today' => $revenueToday,
            'total_products' => $totalProducts,
            'active_products' => $activeProducts,
            'total_vendors' => $activeVendors,
            'pending_vendors' => $pendingVendors,
            'pending_orders' => $pendingOrders,
        ];

        $orderStats = [
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'delivered' => Order::where('status', 'delivered')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];

        $recentOrders = Order::with(['user', 'items'])
            ->latest()
            ->take(10)
            ->get();

        $recentVendors = Vendor::with('user')
            ->latest()
            ->take(5)
            ->get();

        $monthlyOrders = Order::whereNotIn('status', ['cancelled', 'refunded', 'failed'])
            ->where('created_at', '>=', now()->subMonths(6))
            ->selectRaw('SUM(total) as total, MONTH(created_at) as month, YEAR(created_at) as year')
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $chartLabels = [];
        $chartData = [];
        foreach ($monthlyOrders as $row) {
            $chartLabels[] = Carbon::create($row->year, $row->month, 1)->format('M Y');
            $chartData[] = (float) $row->total;
        }

        return view('admin.dashboard.index', compact(
            'stats', 'orderStats', 'recentOrders', 'recentVendors',
            'chartLabels', 'chartData'
        ));
    }
}
