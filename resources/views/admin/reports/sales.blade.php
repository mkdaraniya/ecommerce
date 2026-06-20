@extends('layouts.admin')

@section('title', 'Sales Report')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">Sales Report</h4>
    <small class="text-muted">Overview of sales performance</small>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card bg-primary text-white p-3">
            <h6 class="fw-semibold">Total Revenue</h6>
            <h3 class="fw-bold mb-0">{{ number_format($summary['total_revenue'] ?? 0, 2) }}</h3>
            <small>{{ $summary['orders_count'] ?? 0 }} orders</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-success text-white p-3">
            <h6 class="fw-semibold">Average Order</h6>
            <h3 class="fw-bold mb-0">{{ number_format($summary['avg_order'] ?? 0, 2) }}</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-info text-white p-3">
            <h6 class="fw-semibold">Total Orders</h6>
            <h3 class="fw-bold mb-0">{{ $summary['orders_count'] ?? 0 }}</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-warning text-white p-3">
            <h6 class="fw-semibold">Pending Orders</h6>
            <h3 class="fw-bold mb-0">{{ $summary['pending_orders'] ?? 0 }}</h3>
        </div>
    </div>
</div>

<div class="card card-dashboard">
    <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Sales Data</h6></div>
    <div class="card-body">
        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-3">
                <input type="date" name="start" class="form-control form-control-sm" value="{{ request('start', $startDate ?? '') }}">
            </div>
            <div class="col-md-3">
                <input type="date" name="end" class="form-control form-control-sm" value="{{ request('end', $endDate ?? '') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-search"></i> Filter</button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('admin.reports.sales') }}" class="btn btn-outline-secondary btn-sm w-100">Clear</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-admin mb-0">
                <thead>
                    <tr>
                        <th>Period</th>
                        <th>Orders</th>
                        <th>Revenue</th>
                        <th>Avg Order</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($salesData ?? [] as $data)
                        <tr>
                            <td>{{ $data->period ?? $data->month.'/'.$data->year }}</td>
                            <td>{{ $data->count ?? 0 }}</td>
                            <td class="fw-semibold">{{ number_format($data->total ?? $data->revenue ?? 0, 2) }}</td>
                            <td>{{ number_format(($data->total ?? 0) / max($data->count ?? 1, 1), 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center py-4 text-muted">No sales data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
