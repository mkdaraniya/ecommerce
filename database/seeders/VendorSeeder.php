<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Seeder;

class VendorSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'vendor@example.com')->first();
        if (!$user) {
            return;
        }

        $vendor = Vendor::firstOrCreate(
            ['user_id' => $user->id],
            [
                'company_name' => 'TechGadget Store',
                'store_name' => 'TechGadget Store',
                'slug' => 'techgadget-store',
                'email' => 'vendor@example.com',
                'phone' => '+1 (555) 100-2000',
                'description' => 'Your premier destination for cutting-edge electronics, gadgets, and accessories. We curate the best tech products from around the world at competitive prices.',
                'address' => '123 Tech Street, Silicon Valley, CA 94025, United States',
                'status' => 'active',
                'commission_rate' => 10.00,
                'commission_type' => 'percentage',
                'tax_number' => 'TAX-TECH-2024-001',
                'registration_number' => 'REG-TECH-2024-001',
                'website' => 'https://techgadgetstore.example.com',
                'is_featured' => true,
                'is_verified' => true,
                'verified_at' => now(),
            ]
        );

        $user->roles()->syncWithoutDetaching([Role::where('slug', 'vendor')->first()->id]);
    }
}
