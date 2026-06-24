<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('Admin@123'),
                'phone' => '+1 (555) 000-0001',
                'status' => 'active',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $superAdmin->roles()->syncWithoutDetaching([Role::where('slug', 'super-admin')->first()->id]);

        $vendorUser = User::firstOrCreate(
            ['email' => 'vendor@example.com'],
            [
                'name' => 'John Vendor',
                'password' => Hash::make('Vendor@123'),
                'phone' => '+1 (555) 000-0002',
                'status' => 'active',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $vendorUser->roles()->syncWithoutDetaching([Role::where('slug', 'vendor')->first()->id]);

        $customer = User::firstOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'Jane Customer',
                'password' => Hash::make('Customer@123'),
                'phone' => '+1 (555) 000-0003',
                'status' => 'active',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $customer->roles()->syncWithoutDetaching([Role::where('slug', 'customer')->first()->id]);

        User::firstOrCreate(
            ['email' => 'manager@example.com'],
            [
                'name' => 'Mike Manager',
                'password' => Hash::make('Manager@123'),
                'phone' => '+1 (555) 000-0004',
                'status' => 'active',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        )->roles()->syncWithoutDetaching([Role::where('slug', 'manager')->first()->id]);

        User::firstOrCreate(
            ['email' => 'support@example.com'],
            [
                'name' => 'Sarah Support',
                'password' => Hash::make('Support@123'),
                'phone' => '+1 (555) 000-0005',
                'status' => 'active',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        )->roles()->syncWithoutDetaching([Role::where('slug', 'support-staff')->first()->id]);

        $vendorRole = Role::where('slug', 'vendor')->first();

        User::firstOrCreate(
            ['email' => 'fashion@example.com'],
            [
                'name' => 'Fashion Vendor',
                'password' => Hash::make('Vendor@123'),
                'phone' => '+1 (555) 100-3000',
                'status' => 'active',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        )->roles()->syncWithoutDetaching([$vendorRole->id]);

        User::firstOrCreate(
            ['email' => 'homestyle@example.com'],
            [
                'name' => 'HomeStyle Vendor',
                'password' => Hash::make('Vendor@123'),
                'phone' => '+1 (555) 100-4000',
                'status' => 'active',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        )->roles()->syncWithoutDetaching([$vendorRole->id]);
    }
}
