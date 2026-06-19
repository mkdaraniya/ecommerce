<?php

namespace App\Services;

use App\Models\Permission;
use App\Models\Setting;
use App\Models\Role;
use Illuminate\Support\Facades\Cache;

class CacheService
{
    protected $ttl = 86400;

    public function getUserPermissions($userId)
    {
        return Cache::remember('user_permissions_' . $userId, $this->ttl, function () use ($userId) {
            $user = \App\Models\User::find($userId);
            if (!$user) return collect();

            $roleIds = $user->roles()->pluck('roles.id');

            $permissions = Permission::whereHas('roles', function ($q) use ($roleIds) {
                $q->whereIn('roles.id', $roleIds);
            })->pluck('slug');

            return $permissions;
        });
    }

    public function getUserRoles($userId)
    {
        return Cache::remember('user_roles_' . $userId, $this->ttl, function () use ($userId) {
            $user = \App\Models\User::find($userId);
            if (!$user) return collect();
            return $user->roles()->pluck('slug');
        });
    }

    public function getSettings()
    {
        return Cache::remember('app_settings', $this->ttl, function () {
            $settings = Setting::pluck('value', 'key');
            return $settings;
        });
    }

    public function getSetting($key, $default = null)
    {
        $settings = $this->getSettings();
        return $settings[$key] ?? $default;
    }

    public function clearUserPermissions($userId = null)
    {
        if ($userId) {
            Cache::forget('user_permissions_' . $userId);
            Cache::forget('user_roles_' . $userId);
        }
    }

    public function clearAllPermissions()
    {
        Cache::forget('app_settings');
    }

    public function clearSettings()
    {
        Cache::forget('app_settings');
    }

    public function clearAll()
    {
        Cache::flush();
    }
}
