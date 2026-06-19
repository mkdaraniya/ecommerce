<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;

class ReportController extends Controller
{
    public function index()
    {
        return view('vendor.reports.index');
    }

    public function sales()
    {
        $vendorId = auth()->user()->vendor->id;

        $salesData = Order::where('vendor_id', $vendorId)
            ->completed()
            ->whereBetween('created_at', [request('start_date', now()->startOfMonth()), request('end_date', now()->endOfMonth())])
            ->selectRaw('SUM(total) as total, COUNT(*) as count, DATE(created_at) as date')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $summary = [
            'total_revenue' => $salesData->sum('total'),
            'total_orders' => $salesData->sum('count'),
            'average_order_value' => $salesData->sum('count') > 0 ? $salesData->sum('total') / $salesData->sum('count') : 0,
        ];

        return view('vendor.reports.sales', compact('salesData', 'summary'));
    }

    public function products()
    {
        $vendorId = auth()->user()->vendor->id;

        $products = Product::where('vendor_id', $vendorId)
            ->withCount('orderItems')
            ->withSum('orderItems as total_sold', 'quantity')
            ->orderBy('total_sold', 'desc')
            ->get();

        return view('vendor.reports.products', compact('products'));
    }
}
