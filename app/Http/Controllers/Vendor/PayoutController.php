<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\VendorPayout;

class PayoutController extends Controller
{
    public function index()
    {
        $payouts = VendorPayout::where('vendor_id', auth()->user()->vendor->id)
            ->latest()
            ->paginate(config('marketplace.pagination.admin_per_page'));

        $balance = VendorPayout::where('vendor_id', auth()->user()->vendor->id)
            ->where('status', 'paid')
            ->sum('total');

        $pendingAmount = VendorPayout::where('vendor_id', auth()->user()->vendor->id)
            ->where('status', 'pending')
            ->sum('total');

        return view('vendor.payouts.index', compact('payouts', 'balance', 'pendingAmount'));
    }

    public function show($id)
    {
        $payout = VendorPayout::where('vendor_id', auth()->user()->vendor->id)->findOrFail($id);
        return view('vendor.payouts.show', compact('payout'));
    }
}
