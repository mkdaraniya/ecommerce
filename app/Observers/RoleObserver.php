<?php

namespace App\Observers;

use App\Models\Role;
use Illuminate\Support\Facades\Cache;

class RoleObserver
{
    public function created(Role $role): void
    {
        Cache::flush();
    }

    public function updated(Role $role): void
    {
        Cache::flush();
    }

    public function deleted(Role $role): void
    {
        Cache::flush();
    }

    public function saved(Role $role): void
    {
        Cache::flush();
    }
}
