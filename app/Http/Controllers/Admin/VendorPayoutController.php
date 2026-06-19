<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VendorPayout;
use App\Models\Vendor;
use App\Mail\PayoutProcessedMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class VendorPayoutController extends Controller
{
    public function index()
    {
        $payouts = VendorPayout::with(['vendor'])->latest()->paginate(config('marketplace.pagination.admin_per_page'));
        return view('admin.vendors.payouts', compact('payouts'));
    }

    public function create()
    {
        $vendors = Vendor::active()->verified()->whereHas('bankDetails')->get();
        return view('admin.vendors.payouts-create', compact('vendors'));
    }

    public function process(Request $request, $id)
    {
        $payout = VendorPayout::findOrFail($id);
        $payout->update(['status' => 'paid', 'paid_at' => now()]);

        try {
            Mail::to($payout->vendor->email)->send(new PayoutProcessedMail($payout));
        } catch (\Exception $e) {
            //
        }

        return back()->with('success', 'Payout processed successfully');
    }
}
