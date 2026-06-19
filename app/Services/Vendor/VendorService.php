<?php

namespace App\Services\Vendor;

use App\Models\Vendor;
use App\Models\User;
use App\Models\Role;
use App\Services\Auth\RoleService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VendorService
{
    public function __construct(
        protected RoleService $roleService
    ) {}

    public function register(array $data, User $user): Vendor
    {
        return DB::transaction(function () use ($data, $user) {
            $vendor = Vendor::create([
                'user_id' => $user->id,
                'company_name' => $data['company_name'],
                'store_name' => $data['store_name'],
                'slug' => $data['slug'] ?? Str::slug($data['store_name']),
                'email' => $data['email'] ?? $user->email,
                'phone' => $data['phone'] ?? null,
                'description' => $data['description'] ?? null,
                'address' => $data['address'] ?? null,
                'commission_rate' => $data['commission_rate'] ?? config('marketplace.commission_rate', 10),
                'commission_type' => $data['commission_type'] ?? 'percentage',
                'status' => 'pending',
            ]);

            $vendorRole = Role::where('slug', 'vendor')->first();
            if ($vendorRole) {
                $this->roleService->assignRole($user, $vendorRole);
            }

            return $vendor;
        });
    }

    public function approve(Vendor $vendor): Vendor
    {
        $vendor->update([
            'status' => 'active',
            'is_verified' => true,
            'verified_at' => now(),
        ]);

        $vendor->user->notifications()->create([
            'type' => 'vendor_approved',
            'title' => 'Vendor Account Approved',
            'message' => 'Your vendor account "' . $vendor->store_name . '" has been approved. You can now start selling.',
            'data' => ['vendor_id' => $vendor->id],
        ]);

        return $vendor;
    }

    public function reject(Vendor $vendor, string $reason): Vendor
    {
        $vendor->update([
            'status' => 'rejected',
        ]);

        $vendor->user->notifications()->create([
            'type' => 'vendor_rejected',
            'title' => 'Vendor Account Rejected',
            'message' => 'Your vendor account "' . $vendor->store_name . '" has been rejected. Reason: ' . $reason,
            'data' => ['vendor_id' => $vendor->id, 'reason' => $reason],
        ]);

        return $vendor;
    }

    public function suspend(Vendor $vendor, ?string $reason = null): Vendor
    {
        $vendor->update(['status' => 'suspended']);

        $vendor->products()->update(['status' => 'draft']);

        $vendor->user->notifications()->create([
            'type' => 'vendor_suspended',
            'title' => 'Vendor Account Suspended',
            'message' => 'Your vendor account has been suspended.' . ($reason ? ' Reason: ' . $reason : ''),
            'data' => ['vendor_id' => $vendor->id, 'reason' => $reason],
        ]);

        return $vendor;
    }

    public function getVendorDashboard(Vendor $vendor): array
    {
        $vendor->loadCount('products')->load('products');

        $totalOrders = $vendor->orders()->count();
        $pendingOrders = $vendor->orders()->where('status', 'pending')->count();
        $totalRevenue = $vendor->orders()
            ->whereIn('status', ['delivered', 'completed'])
            ->sum('total');

        $recentOrders = $vendor->orders()
            ->with('items')
            ->latest()
            ->take(5)
            ->get();

        $lowStockProducts = $vendor->products()
            ->where('is_stock_tracked', true)
            ->whereColumn('stock_qty', '<=', 'low_stock_threshold')
            ->get();

        return [
            'vendor' => $vendor,
            'stats' => [
                'total_products' => $vendor->products_count,
                'total_orders' => $totalOrders,
                'pending_orders' => $pendingOrders,
                'total_revenue' => $totalRevenue,
                'average_rating' => $vendor->rating,
            ],
            'recent_orders' => $recentOrders,
            'low_stock_products' => $lowStockProducts,
        ];
    }

    public function getVendorPerformance(Vendor $vendor): array
    {
        $currentMonth = now()->startOfMonth();
        $lastMonth = now()->subMonth()->startOfMonth();

        $currentMonthRevenue = $vendor->orders()
            ->where('created_at', '>=', $currentMonth)
            ->whereIn('status', ['delivered', 'completed'])
            ->sum('total');

        $lastMonthRevenue = $vendor->orders()
            ->whereBetween('created_at', [$lastMonth, $currentMonth])
            ->whereIn('status', ['delivered', 'completed'])
            ->sum('total');

        $currentMonthOrders = $vendor->orders()
            ->where('created_at', '>=', $currentMonth)
            ->count();

        $growthRate = $lastMonthRevenue > 0
            ? round((($currentMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 2)
            : 100;

        return [
            'revenue' => [
                'current_month' => $currentMonthRevenue,
                'last_month' => $lastMonthRevenue,
                'growth_rate' => $growthRate,
            ],
            'orders' => [
                'current_month' => $currentMonthOrders,
                'total' => $vendor->orders()->count(),
            ],
            'products' => [
                'total' => $vendor->products()->count(),
                'active' => $vendor->products()->where('status', 'published')->count(),
            ],
            'rating' => $vendor->rating,
        ];
    }

    public function calculateCommission(Vendor $vendor, float $amount): float
    {
        $rate = $vendor->commission_rate ?? config('marketplace.commission_rate', 10);

        if ($vendor->commission_type === 'fixed') {
            return min($rate, $amount);
        }

        return round(($amount * $rate) / 100, 2);
    }

    public function updateProfile(Vendor $vendor, array $data): Vendor
    {
        if (isset($data['logo'])) {
            if ($vendor->logo) {
                Storage::disk('public')->delete($vendor->logo);
            }
            $data['logo'] = $data['logo']->store('vendors/logos', 'public');
        }

        if (isset($data['banner'])) {
            if ($vendor->banner) {
                Storage::disk('public')->delete($vendor->banner);
            }
            $data['banner'] = $data['banner']->store('vendors/banners', 'public');
        }

        $vendor->update($data);
        return $vendor;
    }

    public function updateVendorStats(Vendor $vendor): void
    {
        $vendor->update([
            'total_products' => $vendor->products()->count(),
            'total_orders' => $vendor->orders()->count(),
            'total_revenue' => $vendor->orders()
                ->whereIn('status', ['delivered', 'completed'])
                ->sum('total'),
        ]);
    }
}
