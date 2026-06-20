@extends('layouts.vendor')

@section('title', 'Sales Report')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">Sales Report</h4>
    <small class="text-muted">Your sales performance</small>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card stat-card-vendor bg-primary text-white p-3">
            <h6 class="fw-semibold">Total Revenue</h6>
            <h3 class="fw-bold mb-0">{{ number_format($summary['total_revenue'] ?? 0, 2) }}</h3>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card stat-card-vendor bg-success text-white p-3">
            <h6 class="fw-semibold">Total Orders</h6>
            <h3 class="fw-bold mb-0">{{ $summary['total_orders'] ?? 0 }}</h3>
        </div>
    </div>
</div>

<div class="card card-vendor">
    <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Sales Data</h6></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin mb-0">
                <thead>
                    <tr>
                        <th>Period</th>
                        <th>Orders</th>
                        <th>Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($salesData ?? [] as $data)
                        <tr>
                            <td>{{ $data->period ?? $data->month.'/'.$data->year }}</td>
                            <td>{{ $data->count ?? 0 }}</td>
                            <td class="fw-semibold">{{ number_format($data->total ?? 0, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center py-4 text-muted">No sales data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
