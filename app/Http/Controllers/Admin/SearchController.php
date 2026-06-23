<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use App\Models\Vendor;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->get('q');

        if (!$keyword) {
            return redirect()->route('admin.dashboard');
        }

        $products = Product::with(['vendor', 'brand'])
            ->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('sku', 'like', "%{$keyword}%");
            })
            ->take(10)
            ->get();

        $users = User::where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%");
            })
            ->take(10)
            ->get();

        $orders = Order::with(['user'])
            ->where(function ($q) use ($keyword) {
                $q->where('order_number', 'like', "%{$keyword}%");
            })
            ->take(10)
            ->get();

        $vendors = Vendor::where(function ($q) use ($keyword) {
                $q->where('store_name', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%");
            })
            ->take(10)
            ->get();

        return view('admin.search.index', compact('keyword', 'products', 'users', 'orders', 'vendors'));
    }
}
