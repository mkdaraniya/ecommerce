@extends('layouts.admin')

@section('title', 'Activity Log Detail')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">Activity Log Detail</h4>
    <small class="text-muted">View activity details</small>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="fw-semibold text-muted small">User</label>
                <p class="mb-0">{{ $log->causer->name ?? 'System' }}</p>
            </div>
            <div class="col-md-4">
                <label class="fw-semibold text-muted small">Action</label>
                <p class="mb-0"><span class="badge bg-info badge-status">{{ $log->description ?? 'N/A' }}</span></p>
            </div>
            <div class="col-md-4">
                <label class="fw-semibold text-muted small">IP Address</label>
                <p class="mb-0">{{ $log->ip_address ?? 'N/A' }}</p>
            </div>
            <div class="col-12">
                <label class="fw-semibold text-muted small">Date</label>
                <p class="mb-0">{{ $log->created_at->format('M d, Y h:i:s A') }}</p>
            </div>
            <div class="col-12">
                <label class="fw-semibold text-muted small">Properties</label>
                <pre class="bg-light p-3 rounded mt-1"><code>{{ json_encode($log->properties, JSON_PRETTY_PRINT) }}</code></pre>
            </div>
        </div>
        <div class="mt-4">
            <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-outline-secondary">Back to Logs</a>
        </div>
    </div>
</div>
@endsection
