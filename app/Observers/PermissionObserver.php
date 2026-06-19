<?php

namespace App\Observers;

use App\Models\Permission;
use Illuminate\Support\Facades\Cache;

class PermissionObserver
{
    public function created(Permission $permission): void
    {
        Cache::flush();
    }

    public function updated(Permission $permission): void
    {
        Cache::flush();
    }

    public function deleted(Permission $permission): void
    {
        Cache::flush();
    }
}
