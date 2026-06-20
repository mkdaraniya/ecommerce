@extends('layouts.vendor')

@section('title', 'Orders')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">Orders</h4>
    <small class="text-muted">Manage customer orders</small>
</div>

<div class="card card-vendor">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin mb-0">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Products</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders ?? [] as $order)
                        <tr>
                            <td class="fw-semibold">#{{ $order->id }}</td>
                            <td><small>{{ $order->user->name ?? 'N/A' }}</small></td>
                            <td>{{ $order->items_count ?? 0 }}</td>
                            <td class="fw-semibold">{{ number_format($order->total, 2) }}</td>
                            <td>
                                <span class="badge bg-{{ $order->status === 'delivered' ? 'success' : ($order->status === 'pending' ? 'warning' : ($order->status === 'cancelled' ? 'danger' : 'info')) }} badge-status">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td><small>{{ $order->created_at->format('M d, Y') }}</small></td>
                            <td>
                                <a href="{{ route('vendor.orders.show', $order->id) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">No orders yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $orders->links() ?? '' }}</div>
    </div>
</div>
@endsection
