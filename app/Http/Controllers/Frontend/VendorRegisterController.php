<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Vendor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class VendorRegisterController extends Controller
{
    public function showForm()
    {
        return view('frontend.auth.vendor-register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'store_name' => 'required|string|max:255',
            'store_description' => 'nullable|string|max:1000',
            'phone' => 'required|string|max:20',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            $vendor = Vendor::create([
                'user_id' => $user->id,
                'company_name' => $request->store_name,
                'store_name' => $request->store_name,
                'slug' => Str::slug($request->store_name) . '-' . Str::random(4),
                'description' => $request->store_description,
                'email' => $request->email,
                'phone' => $request->phone,
                'status' => 'active',
            ]);

            $vendorRole = Role::where('slug', 'vendor')->first();
            if ($vendorRole) {
                $user->roles()->syncWithoutDetaching([$vendorRole->id]);
            }
        });

        return redirect()->route('login')->with('success', 'Vendor registration successful! Please login to access your dashboard.');
    }
}
