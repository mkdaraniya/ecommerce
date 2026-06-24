<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\VendorPayout;
use App\Services\Vendor\VendorPayoutService;

class PayoutController extends Controller
{
    public function index(VendorPayoutService $payoutService)
    {
        $vendor = auth()->user()->vendor;

        $payouts = VendorPayout::where('vendor_id', $vendor->id)
            ->latest()
            ->paginate(config('marketplace.pagination.admin_per_page'));

        $balance = $payoutService->getPendingAmount($vendor);
        $pendingAmount = VendorPayout::where('vendor_id', $vendor->id)
            ->where('status', 'pending')
            ->sum('amount');

        return view('vendor.payouts.index', compact('payouts', 'balance', 'pendingAmount'));
    }

    public function show($id)
    {
        $payout = VendorPayout::where('vendor_id', auth()->user()->vendor->id)->findOrFail($id);
        return view('vendor.payouts.show', compact('payout'));
    }
}
