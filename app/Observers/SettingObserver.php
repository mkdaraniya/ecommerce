<?php

namespace App\Observers;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingObserver
{
    public function saved(Setting $setting): void
    {
        Cache::forget('marketplace.settings');
        Cache::forget("marketplace.setting.{$setting->key}");
        Cache::forget('app_settings');
    }

    public function updated(Setting $setting): void
    {
        Cache::forget('marketplace.settings');
        Cache::forget("marketplace.setting.{$setting->key}");
        Cache::forget('app_settings');
    }
}
