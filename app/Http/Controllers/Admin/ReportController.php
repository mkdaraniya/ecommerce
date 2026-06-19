<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Vendor;
use App\Models\User;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function sales()
    {
        $startDate = request('start_date', now()->startOfMonth());
        $endDate = request('end_date', now()->endOfMonth());

        $salesData = Order::completed()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('SUM(total) as total, COUNT(*) as count, DATE(created_at) as date')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $summary = [
            'total_revenue' => $salesData->sum('total'),
            'total_orders' => $salesData->sum('count'),
            'average_order_value' => $salesData->sum('count') > 0 ? $salesData->sum('total') / $salesData->sum('count') : 0,
        ];

        return view('admin.reports.sales', compact('salesData', 'summary', 'startDate', 'endDate'));
    }

    public function products()
    {
        $products = Product::withCount(['orderItems', 'reviews'])
            ->withSum('orderItems as total_sold', 'quantity')
            ->orderBy('total_sold', 'desc')
            ->take(100)
            ->get();

        return view('admin.reports.products', compact('products'));
    }

    public function vendors()
    {
        $vendors = Vendor::withCount(['products', 'orders'])
            ->withSum('orders as total_revenue', 'total')
            ->orderBy('total_revenue', 'desc')
            ->paginate(config('marketplace.pagination.admin_per_page'));

        return view('admin.reports.vendors', compact('vendors'));
    }

    public function customers()
    {
        $customers = User::whereHas('roles', fn($q) => $q->where('slug', 'customer'))
            ->withCount('orders')
            ->withSum('orders as total_spent', 'total')
            ->orderBy('total_spent', 'desc')
            ->paginate(config('marketplace.pagination.admin_per_page'));

        return view('admin.reports.customers', compact('customers'));
    }

    public function orders()
    {
        $statuses = config('marketplace.order.statuses');
        $statusCounts = [];
        foreach ($statuses as $status) {
            $statusCounts[$status] = Order::byStatus($status)->count();
        }

        $monthlyOrders = Order::where('created_at', '>=', now()->subMonths(12))
            ->selectRaw('COUNT(*) as count, MONTH(created_at) as month, YEAR(created_at) as year')
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        return view('admin.reports.orders', compact('statusCounts', 'monthlyOrders'));
    }
}
