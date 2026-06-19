<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            UserSeeder::class,
            CurrencySeeder::class,
            ShippingMethodSeeder::class,
            CategorySeeder::class,
            BrandSeeder::class,
            AttributeSeeder::class,
            VendorSeeder::class,
            ProductSeeder::class,
            CouponSeeder::class,
            CmsPageSeeder::class,
            BlogPostSeeder::class,
            BannerSeeder::class,
            SettingSeeder::class,
            ReviewSeeder::class,
        ]);
    }
}
