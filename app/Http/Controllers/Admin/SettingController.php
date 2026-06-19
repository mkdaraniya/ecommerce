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
        $request->validate([
            'settings' => 'required|array',
            'settings.*.key' => 'required|string',
            'settings.*.value' => 'nullable',
            'settings.*.type' => 'nullable|string|in:string,boolean,integer,float,json,array',
        ]);

        foreach ($request->settings as $item) {
            Setting::updateOrCreate(
                ['key' => $item['key']],
                [
                    'value' => is_array($item['value'] ?? null) ? json_encode($item['value']) : ($item['value'] ?? ''),
                    'type' => $item['type'] ?? 'string',
                ]
            );
        }

        return redirect()->route('admin.settings.index')->with('success', 'Settings updated successfully');
    }
}
