@extends('layouts.admin')

@section('title', 'Manage Orders')

@section('content')
    <div class="content-header">
        <h4 class="fw-bold mb-0">Orders</h4>
        <small class="text-muted">View and manage customer orders</small>
    </div>

    <div class="card card-dashboard">
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Order #, Customer, Email..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                        <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        <option value="refunded" {{ request('status') == 'refunded' ? 'selected' : '' }}>Refunded</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="payment_status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Payment Status</option>
                        <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="failed" {{ request('payment_status') == 'failed' ? 'selected' : '' }}>Failed</option>
                        <option value="refunded" {{ request('payment_status') == 'refunded' ? 'selected' : '' }}>Refunded</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}" placeholder="From">
                </div>
                <div class="col-md-1">
                    <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}" placeholder="To">
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-search"></i></button>
                </div>
                <div class="col-md-1">
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm w-100">Clear</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-admin mb-0">
                    <thead>
                        <tr>
                            @php $sortBy = request('sort_by', 'created_at'); $sortOrder = request('sort_order', 'desc'); @endphp
                            <th><a href="{{ route('admin.orders.index', array_merge(request()->query(), ['sort_by' => 'order_number', 'sort_order' => $sortBy === 'order_number' && $sortOrder === 'asc' ? 'desc' : 'asc'])) }}" class="text-decoration-none text-dark">Order # {!! $sortBy === 'order_number' ? ($sortOrder === 'asc' ? '▲' : '▼') : '' !!}</a></th>
                            <th>Customer</th>
                            <th>Items</th>
                            <th><a href="{{ route('admin.orders.index', array_merge(request()->query(), ['sort_by' => 'total', 'sort_order' => $sortBy === 'total' && $sortOrder === 'asc' ? 'desc' : 'asc'])) }}" class="text-decoration-none text-dark">Total {!! $sortBy === 'total' ? ($sortOrder === 'asc' ? '▲' : '▼') : '' !!}</a></th>
                            <th><a href="{{ route('admin.orders.index', array_merge(request()->query(), ['sort_by' => 'payment_status', 'sort_order' => $sortBy === 'payment_status' && $sortOrder === 'asc' ? 'desc' : 'asc'])) }}" class="text-decoration-none text-dark">Payment {!! $sortBy === 'payment_status' ? ($sortOrder === 'asc' ? '▲' : '▼') : '' !!}</a></th>
                            <th><a href="{{ route('admin.orders.index', array_merge(request()->query(), ['sort_by' => 'status', 'sort_order' => $sortBy === 'status' && $sortOrder === 'asc' ? 'desc' : 'asc'])) }}" class="text-decoration-none text-dark">Status {!! $sortBy === 'status' ? ($sortOrder === 'asc' ? '▲' : '▼') : '' !!}</a></th>
                            <th><a href="{{ route('admin.orders.index', array_merge(request()->query(), ['sort_by' => 'created_at', 'sort_order' => $sortBy === 'created_at' && $sortOrder === 'asc' ? 'desc' : 'asc'])) }}" class="text-decoration-none text-dark">Date {!! $sortBy === 'created_at' ? ($sortOrder === 'asc' ? '▲' : '▼') : '' !!}</a></th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders ?? [] as $order)
                            <tr>
                                <td class="fw-semibold">#{{ $order->order_number }}</td>
                                <td>
                                    <span class="d-block">{{ $order->user->name ?? 'Guest' }}</span>
                                    <small class="text-muted">{{ $order->user->email ?? '' }}</small>
                                </td>
                                <td>{{ $order->items_count ?? $order->items->count() }}</td>
                                <td class="fw-semibold">{{ number_format($order->total, 2) }} {{ config('settings.currency', 'USD') }}</td>
                                <td>
                                    <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : ($order->payment_status === 'pending' ? 'warning' : 'danger') }} badge-status">
                                        {{ ucfirst($order->payment_status) }}
                                    </span>
                                </td>
                                <td>
                                    @php
                                        $statusColors = ['pending'=>'warning','processing'=>'info','shipped'=>'primary','delivered'=>'success','cancelled'=>'danger','refunded'=>'secondary'];
                                    @endphp
                                    <span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }} badge-status">{{ ucfirst($order->status) }}</span>
                                </td>
                                <td><small>{{ $order->created_at->format('M d, Y') }}</small></td>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center py-4 text-muted">No orders found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $orders->appends(request()->query())->links() ?? '' }}</div>
        </div>
    </div>
@endsection
