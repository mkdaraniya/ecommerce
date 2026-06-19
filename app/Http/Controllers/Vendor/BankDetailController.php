<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\VendorBankDetail;
use Illuminate\Http\Request;

class BankDetailController extends Controller
{
    public function edit()
    {
        $bankDetails = auth()->user()->vendor->bankDetails;
        return view('vendor.bank-details', compact('bankDetails'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'bank_name' => 'required|string|max:255',
            'bank_code' => 'nullable|string|max:50',
            'branch_name' => 'nullable|string|max:255',
            'account_holder_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:50',
            'iban' => 'nullable|string|max:34',
            'swift_code' => 'nullable|string|max:11',
        ]);

        $vendor = auth()->user()->vendor;

        VendorBankDetail::updateOrCreate(
            ['vendor_id' => $vendor->id],
            $request->all()
        );

        return redirect()->route('vendor.bank-details.edit')->with('success', 'Bank details updated successfully');
    }
}
