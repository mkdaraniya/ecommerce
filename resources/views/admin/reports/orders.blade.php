@extends('layouts.admin')

@section('title', 'Order Report')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">Order Report</h4>
    <small class="text-muted">Order status distribution</small>
</div>

<div class="row g-3 mb-4">
    @foreach($statusCounts ?? [] as $status => $count)
        <div class="col-md-3">
            <div class="card stat-card p-3 border">
                <h6 class="fw-semibold text-muted">{{ ucfirst($status) }}</h6>
                <h3 class="fw-bold mb-0">{{ $count }}</h3>
            </div>
        </div>
    @endforeach
</div>

<div class="card card-dashboard">
    <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Monthly Orders</h6></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin mb-0">
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Orders</th>
                        <th>Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($monthlyOrders ?? [] as $monthly)
                        <tr>
                            <td>{{ $monthly->year }}-{{ str_pad($monthly->month, 2, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $monthly->count ?? 0 }}</td>
                            <td class="fw-semibold">{{ number_format($monthly->total ?? 0, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center py-4 text-muted">No data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
