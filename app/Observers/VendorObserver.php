<?php

namespace App\Observers;

use App\Models\Vendor;
use App\Models\ActivityLog;
use App\Models\Role;
use Illuminate\Support\Str;

class VendorObserver
{
    public function creating(Vendor $vendor): void
    {
        if (empty($vendor->slug)) {
            $vendor->slug = Str::slug($vendor->shop_name) . '-' . Str::random(4);
        }
    }

    public function created(Vendor $vendor): void
    {
        $vendorRole = Role::where('slug', 'vendor')->first();
        if ($vendorRole && $vendor->user) {
            $vendor->user->roles()->syncWithoutDetaching([$vendorRole->id]);
        }

        ActivityLog::create([
            'type' => 'vendor_created',
            'description' => "Vendor {$vendor->shop_name} was registered",
            'reference_type' => 'vendor',
            'reference_id' => $vendor->id,
            'user_id' => $vendor->user_id,
        ]);
    }

    public function updated(Vendor $vendor): void
    {
        if ($vendor->isDirty('status')) {
            $oldStatus = $vendor->getOriginal('status');
            ActivityLog::create([
                'type' => 'vendor_status_changed',
                'description' => "Vendor {$vendor->shop_name} status changed from " . ($oldStatus ? 'active' : 'inactive') . ' to ' . ($vendor->status ? 'active' : 'inactive'),
                'data' => ['old_status' => $oldStatus, 'new_status' => $vendor->status],
                'reference_type' => 'vendor',
                'reference_id' => $vendor->id,
            ]);
        }
    }
}
