<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $vendor = Auth::user()->vendor;
        if (!$vendor) {
            return redirect()->route('vendor.profile.edit')->with('error', 'Please complete your vendor profile');
        }

        $stats = [
            'total_products' => $vendor->products()->count(),
            'total_orders' => $vendor->orders()->count(),
            'total_revenue' => $vendor->orders()->completed()->sum('total'),
            'pending_orders' => $vendor->orders()->pending()->count(),
            'total_reviews' => Review::where('vendor_id', $vendor->id)->count(),
            'average_rating' => $vendor->rating,
            'low_stock_products' => $vendor->products()->where('track_inventory', true)
                ->whereColumn('stock_quantity', '<=', 'low_stock_threshold')->count(),
        ];

        $recentOrders = $vendor->orders()->with('user')->latest()->take(10)->get();
        $recentReviews = Review::where('vendor_id', $vendor->id)->with('user', 'product')->latest()->take(5)->get();

        return view('vendor.dashboard', compact('vendor', 'stats', 'recentOrders', 'recentReviews'));
    }
}
