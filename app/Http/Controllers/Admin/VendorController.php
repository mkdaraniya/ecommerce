<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use App\Models\User;
use App\Events\VendorApproved;
use App\Events\VendorRejected;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = Vendor::with(['user', 'products'])->latest()->paginate(config('marketplace.pagination.admin_per_page'));
        return view('admin.vendors.index', compact('vendors'));
    }

    public function show($id)
    {
        $vendor = Vendor::with(['user', 'products', 'documents', 'bankDetails', 'payouts'])->findOrFail($id);
        return view('admin.vendors.show', compact('vendor'));
    }

    public function create()
    {
        $users = User::whereDoesntHave('vendor')->get();
        return view('admin.vendors.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'shop_name' => 'required|string|max:255|unique:vendors',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
        ]);

        $vendor = Vendor::create($request->all());
        return redirect()->route('admin.vendors.index')->with('success', 'Vendor created successfully');
    }

    public function edit($id)
    {
        $vendor = Vendor::findOrFail($id);
        return view('admin.vendors.edit', compact('vendor'));
    }

    public function update(Request $request, $id)
    {
        $vendor = Vendor::findOrFail($id);
        $request->validate([
            'shop_name' => 'required|string|max:255|unique:vendors,shop_name,' . $id,
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'status' => 'boolean',
        ]);

        $vendor->update($request->all());
        return redirect()->route('admin.vendors.index')->with('success', 'Vendor updated successfully');
    }

    public function approve($id)
    {
        $vendor = Vendor::findOrFail($id);
        $vendor->update(['status' => true, 'is_verified' => true, 'verified_at' => now()]);
        event(new VendorApproved($vendor));
        return back()->with('success', 'Vendor approved successfully');
    }

    public function reject(Request $request, $id)
    {
        $vendor = Vendor::findOrFail($id);
        $request->validate(['reason' => 'nullable|string|max:1000']);
        $vendor->update(['status' => false, 'is_verified' => false]);
        event(new VendorRejected($vendor, $request->reason));
        return back()->with('success', 'Vendor rejected');
    }

    public function suspend($id)
    {
        $vendor = Vendor::findOrFail($id);
        $vendor->update(['status' => false]);
        return back()->with('success', 'Vendor suspended');
    }
}
