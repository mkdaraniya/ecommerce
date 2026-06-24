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
        $vendorRole = Role::where('slug', 'vendor')->first();

        $vendors = [
            [
                'user_email' => 'vendor@example.com',
                'data' => [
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
                ],
            ],
            [
                'user_email' => 'fashion@example.com',
                'data' => [
                    'company_name' => 'FashionHub',
                    'store_name' => 'FashionHub',
                    'slug' => 'fashionhub',
                    'email' => 'fashion@example.com',
                    'phone' => '+1 (555) 200-3000',
                    'description' => 'Trendsetting fashion for men and women. From streetwear to formal, we bring you the latest styles from top brands at unbeatable prices.',
                    'address' => '456 Fashion Avenue, New York, NY 10001, United States',
                    'status' => 'active',
                    'commission_rate' => 12.00,
                    'commission_type' => 'percentage',
                    'tax_number' => 'TAX-FASHION-2024-001',
                    'registration_number' => 'REG-FASHION-2024-001',
                    'website' => 'https://fashionhub.example.com',
                    'is_featured' => true,
                    'is_verified' => true,
                    'verified_at' => now(),
                ],
            ],
            [
                'user_email' => 'homestyle@example.com',
                'data' => [
                    'company_name' => 'HomeStyle Living',
                    'store_name' => 'HomeStyle Living',
                    'slug' => 'homestyle-living',
                    'email' => 'homestyle@example.com',
                    'phone' => '+1 (555) 300-4000',
                    'description' => 'Transform your home with our curated collection of furniture, decor, kitchen essentials, and garden supplies. Quality products for every room.',
                    'address' => '789 Home Lane, Chicago, IL 60601, United States',
                    'status' => 'active',
                    'commission_rate' => 8.00,
                    'commission_type' => 'percentage',
                    'tax_number' => 'TAX-HOME-2024-001',
                    'registration_number' => 'REG-HOME-2024-001',
                    'website' => 'https://homestyleliving.example.com',
                    'is_featured' => true,
                    'is_verified' => true,
                    'verified_at' => now(),
                ],
            ],
        ];

        foreach ($vendors as $vendorData) {
            $user = User::where('email', $vendorData['user_email'])->first();
            if (!$user) {
                continue;
            }

            Vendor::firstOrCreate(
                ['user_id' => $user->id],
                $vendorData['data']
            );

            $user->roles()->syncWithoutDetaching([$vendorRole->id]);
        }
    }
}
