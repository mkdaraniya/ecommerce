<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            'dashboard', 'users', 'roles', 'permissions', 'vendors',
            'products', 'categories', 'brands', 'attributes', 'orders',
            'payments', 'shipments', 'reviews', 'coupons', 'currencies',
            'shipping', 'tax', 'cms-pages', 'blog-posts', 'banners',
            'sliders', 'settings', 'seo', 'notifications', 'reports',
            'activity-logs', 'contact-messages', 'inventory',
        ];

        $actions = ['create', 'read', 'update', 'delete'];

        foreach ($modules as $module) {
            foreach ($actions as $action) {
                Permission::firstOrCreate(
                    ['slug' => "{$module}.{$action}"],
                    [
                        'name' => ucwords(str_replace('-', ' ', "{$action} {$module}")),
                        'description' => "Can {$action} " . str_replace('-', ' ', $module),
                        'guard_name' => 'web',
                        'module' => $module,
                    ]
                );
            }
        }

        $additionalPermissions = [
            ['name' => 'Manage Settings', 'slug' => 'settings.manage', 'description' => 'Can manage system settings', 'guard_name' => 'web', 'module' => 'settings'],
            ['name' => 'Export Data', 'slug' => 'reports.export', 'description' => 'Can export reports and data', 'guard_name' => 'web', 'module' => 'reports'],
            ['name' => 'Approve Vendors', 'slug' => 'vendors.approve', 'description' => 'Can approve or reject vendor applications', 'guard_name' => 'web', 'module' => 'vendors'],
            ['name' => 'Manage Payouts', 'slug' => 'vendors.payouts', 'description' => 'Can manage vendor payouts', 'guard_name' => 'web', 'module' => 'vendors'],
            ['name' => 'View Analytics', 'slug' => 'reports.analytics', 'description' => 'Can view analytics and statistics', 'guard_name' => 'web', 'module' => 'reports'],
            ['name' => 'Manage System', 'slug' => 'system.manage', 'description' => 'Full system management access', 'guard_name' => 'web', 'module' => 'system'],
        ];

        foreach ($additionalPermissions as $perm) {
            Permission::firstOrCreate(['slug' => $perm['slug']], $perm);
        }

        $superAdmin = Role::where('slug', 'super-admin')->first();
        if ($superAdmin) {
            $superAdmin->permissions()->sync(Permission::pluck('id'));
        }

        $admin = Role::where('slug', 'admin')->first();
        if ($admin) {
            $adminPermissions = Permission::whereNotIn('slug', ['system.manage'])->pluck('id');
            $admin->permissions()->sync($adminPermissions);
        }

        $vendor = Role::where('slug', 'vendor')->first();
        if ($vendor) {
            $vendorPermSlugs = [
                'products.create', 'products.read', 'products.update', 'products.delete',
                'orders.read', 'orders.update',
                'reviews.read',
                'inventory.read', 'inventory.update',
                'notifications.read',
                'dashboard.read',
            ];
            $vendorPerms = Permission::whereIn('slug', $vendorPermSlugs)->pluck('id');
            $vendor->permissions()->sync($vendorPerms);
        }
    }
}
