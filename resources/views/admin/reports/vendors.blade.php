@extends('layouts.admin')

@section('title', 'Vendor Report')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">Vendor Report</h4>
    <small class="text-muted">Vendor performance overview</small>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin mb-0">
                <thead>
                    <tr>
                        <th>Store</th>
                        <th>Owner</th>
                        <th>Products</th>
                        <th>Orders</th>
                        <th>Revenue</th>
                        <th>Commission</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vendors ?? [] as $vendor)
                        <tr>
                            <td class="fw-semibold">{{ $vendor->store_name }}</td>
                            <td><small>{{ $vendor->user->name ?? 'N/A' }}</small></td>
                            <td>{{ $vendor->products_count ?? 0 }}</td>
                            <td>{{ $vendor->orders_count ?? 0 }}</td>
                            <td class="fw-semibold">{{ number_format($vendor->revenue ?? 0, 2) }}</td>
                            <td>{{ $vendor->commission_rate ?? 0 }}%</td>
                            <td>
                                <span class="badge bg-{{ $vendor->status === 'approved' ? 'success' : ($vendor->status === 'pending' ? 'warning' : 'danger') }} badge-status">{{ ucfirst($vendor->status) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">No vendors found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
