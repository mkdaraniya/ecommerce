<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->groupBy('group');
        $groups = Setting::distinct()->pluck('group')->filter()->values();
        return view('admin.settings.index', compact('settings', 'groups'));
    }

    public function update(Request $request)
    {
        $excluded = ['_token', '_method'];
        foreach ($request->except($excluded) as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => is_array($value) ? json_encode($value) : ($value ?? ''),
                    'type' => is_array($value) ? 'json' : (is_bool($value) ? 'boolean' : 'string'),
                ]
            );
        }

        return redirect()->route('admin.settings.index')->with('success', 'Settings updated successfully');
    }
}
