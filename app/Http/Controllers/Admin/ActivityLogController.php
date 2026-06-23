<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;

class ActivityLogController extends Controller
{
    public function index()
    {
        $logs = ActivityLog::with('user')
            ->when(request('type'), fn($q) => $q->where('type', request('type')))
            ->when(request('user'), fn($q) => $q->whereHas('user', fn($q2) => $q2->where('name', 'like', '%' . request('user') . '%')))
            ->latest()
            ->paginate(config('marketplace.pagination.admin_per_page'));

        $types = ActivityLog::distinct()->pluck('type')->sort()->values();

        return view('admin.activity-logs.index', compact('logs', 'types'));
    }

    public function show($id)
    {
        $log = ActivityLog::with('user')->findOrFail($id);
        return view('admin.activity-logs.show', compact('log'));
    }
}
