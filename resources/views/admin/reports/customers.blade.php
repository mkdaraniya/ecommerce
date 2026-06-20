@extends('layouts.admin')

@section('title', 'Customer Report')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">Customer Report</h4>
    <small class="text-muted">Customer activity overview</small>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin mb-0">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Email</th>
                        <th>Orders</th>
                        <th>Total Spent</th>
                        <th>Avg Order</th>
                        <th>Last Order</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers ?? [] as $customer)
                        <tr>
                            <td class="fw-semibold">{{ $customer->name }}</td>
                            <td><small>{{ $customer->email }}</small></td>
                            <td>{{ $customer->orders_count ?? 0 }}</td>
                            <td class="fw-semibold">{{ number_format($customer->total_spent ?? 0, 2) }}</td>
                            <td>{{ number_format(($customer->total_spent ?? 0) / max($customer->orders_count ?? 1, 1), 2) }}</td>
                            <td><small>{{ $customer->last_order_date ? $customer->last_order_date->format('M d, Y') : 'N/A' }}</small></td>
                            <td><small>{{ $customer->created_at->format('M d, Y') }}</small></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">No customers found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
