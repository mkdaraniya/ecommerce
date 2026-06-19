<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Setting;

class SettingController extends Controller
{
    public function publicSettings()
    {
        $settings = Setting::public()->get()->pluck('value', 'key');
        return response()->json(['success' => true, 'data' => $settings]);
    }
}
