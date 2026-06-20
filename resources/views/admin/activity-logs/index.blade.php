@extends('layouts.admin')

@section('title', 'Activity Logs')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">Activity Logs</h4>
    <small class="text-muted">System activity and audit trail</small>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-3">
                <select name="type" class="form-select form-select-sm">
                    <option value="">All Types</option>
                    @foreach($types ?? [] as $type)
                        <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="text" name="user" class="form-control form-control-sm" placeholder="User..." value="{{ request('user') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-search"></i> Filter</button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-outline-secondary btn-sm w-100">Clear</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-admin mb-0">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Action</th>
                        <th>Description</th>
                        <th>IP</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs ?? [] as $log)
                        <tr>
                            <td><small>{{ $log->causer->name ?? 'System' }}</small></td>
                            <td><span class="badge bg-info badge-status">{{ $log->description ?? 'N/A' }}</span></td>
                            <td class="text-wrap" style="max-width:300px;"><small>{{ $log->properties?->toJson() ? Str::limit($log->properties->toJson(), 80) : '-' }}</small></td>
                            <td><small>{{ $log->ip_address ?? '-' }}</small></td>
                            <td><small>{{ $log->created_at->format('M d, Y h:i A') }}</small></td>
                            <td>
                                <a href="{{ route('admin.activity-logs.show', $log->id) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">No activity logs found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $logs->links() ?? '' }}</div>
    </div>
</div>
@endsection
