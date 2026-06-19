<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'Super Admin', 'slug' => 'super-admin', 'description' => 'Full system access with all permissions', 'guard_name' => 'web', 'is_system' => true, 'sort_order' => 1],
            ['name' => 'Admin', 'slug' => 'admin', 'description' => 'Administrative access to manage the marketplace', 'guard_name' => 'web', 'is_system' => true, 'sort_order' => 2],
            ['name' => 'Manager', 'slug' => 'manager', 'description' => 'Can manage products, orders, and vendors', 'guard_name' => 'web', 'is_system' => false, 'sort_order' => 3],
            ['name' => 'Vendor', 'slug' => 'vendor', 'description' => 'Can manage own products, orders, and store', 'guard_name' => 'web', 'is_system' => true, 'sort_order' => 4],
            ['name' => 'Vendor Staff', 'slug' => 'vendor-staff', 'description' => 'Limited access to vendor operations', 'guard_name' => 'web', 'is_system' => false, 'sort_order' => 5],
            ['name' => 'Support Staff', 'slug' => 'support-staff', 'description' => 'Can manage customer inquiries and support tickets', 'guard_name' => 'web', 'is_system' => false, 'sort_order' => 6],
            ['name' => 'Inventory Staff', 'slug' => 'inventory-staff', 'description' => 'Can manage inventory and stock levels', 'guard_name' => 'web', 'is_system' => false, 'sort_order' => 7],
            ['name' => 'Finance Staff', 'slug' => 'finance-staff', 'description' => 'Can manage payouts, commissions, and financial reports', 'guard_name' => 'web', 'is_system' => false, 'sort_order' => 8],
            ['name' => 'Customer', 'slug' => 'customer', 'description' => 'Regular customer account', 'guard_name' => 'web', 'is_system' => true, 'sort_order' => 9],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['slug' => $role['slug']], $role);
        }
    }
}
