@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="content-header">
        <h4 class="fw-bold mb-0">Dashboard</h4>
        <small class="text-muted">Welcome back, {{ Auth::user()->name ?? 'Admin' }}!</small>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="card stat-card bg-primary text-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold mb-0">{{ $stats['total_users'] ?? 0 }}</h6>
                        <small>Total Users</small>
                    </div>
                    <i class="bi bi-people fs-2 opacity-50"></i>
                </div>
                <small class="mt-2 opacity-75">+{{ $stats['new_users_today'] ?? 0 }} today</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card stat-card bg-success text-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold mb-0">{{ $stats['total_vendors'] ?? 0 }}</h6>
                        <small>Total Vendors</small>
                    </div>
                    <i class="bi bi-shop fs-2 opacity-50"></i>
                </div>
                <small class="mt-2 opacity-75">{{ $stats['pending_vendors'] ?? 0 }} pending</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card stat-card bg-info text-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold mb-0">{{ $stats['total_products'] ?? 0 }}</h6>
                        <small>Total Products</small>
                    </div>
                    <i class="bi bi-box fs-2 opacity-50"></i>
                </div>
                <small class="mt-2 opacity-75">{{ $stats['active_products'] ?? 0 }} active</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card stat-card bg-warning text-dark p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold mb-0">{{ $stats['total_orders'] ?? 0 }}</h6>
                        <small>Total Orders</small>
                    </div>
                    <i class="bi bi-truck fs-2 opacity-50"></i>
                </div>
                <small class="mt-2 opacity-75">{{ $stats['pending_orders'] ?? 0 }} pending</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card stat-card bg-danger text-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold mb-0">{{ config('settings.currency', 'USD') }}{{ number_format($stats['total_revenue'] ?? 0, 2) }}</h6>
                        <small>Total Revenue</small>
                    </div>
                    <i class="bi bi-cash-stack fs-2 opacity-50"></i>
                </div>
                <small class="mt-2 opacity-75">{{ config('settings.currency', 'USD') }}{{ number_format($stats['revenue_today'] ?? 0, 2) }} today</small>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="card card-dashboard">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">Monthly Sales</h6>
                    <select class="form-select form-select-sm w-auto">
                        <option>Last 6 months</option>
                        <option>Last 12 months</option>
                        <option>This year</option>
                    </select>
                </div>
                <div class="card-body">
                    <canvas id="salesChart" height="250"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-dashboard">
                <div class="card-header bg-white">
                    <h6 class="mb-0 fw-bold">Order Status</h6>
                </div>
                <div class="card-body">
                    <canvas id="orderStatusChart" height="250"></canvas>
                    <div class="mt-3">
                        @php
                            $statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
                            $colors = ['warning', 'info', 'primary', 'success', 'danger'];
                        @endphp
                        @foreach($statuses as $i => $status)
                            <div class="d-flex justify-content-between align-items-center mb-2 small">
                                <div>
                                    <span class="badge bg-{{ $colors[$i] }} badge-status">{{ ucfirst($status) }}</span>
                                </div>
                                <span class="fw-semibold">{{ $orderStats[$status] ?? 0 }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card card-dashboard">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">Recent Orders</h6>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-admin mb-0">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Customer</th>
                                    <th>Items</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentOrders ?? [] as $order)
                                    <tr>
                                        <td class="fw-semibold">#{{ $order->order_number }}</td>
                                        <td>{{ $order->customer_name ?? 'N/A' }}</td>
                                        <td>{{ $order->items_count ?? $order->items->count() }}</td>
                                        <td class="fw-semibold">{{ number_format($order->total, 2) }} {{ config('settings.currency', 'USD') }}</td>
                                        <td>
                                            @php
                                                $statusColors = ['pending'=>'warning','processing'=>'info','shipped'=>'primary','delivered'=>'success','cancelled'=>'danger'];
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
                                    <tr><td colspan="7" class="text-center py-4 text-muted">No orders yet</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card card-dashboard">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">Recent Vendors</h6>
                    <a href="{{ route('admin.vendors.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-admin mb-0">
                            <thead>
                                <tr>
                                    <th>Store</th>
                                    <th>Owner</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentVendors ?? [] as $vendor)
                                    <tr>
                                        <td class="fw-semibold">
                                            <a href="{{ route('admin.vendors.show', $vendor->id) }}" class="text-decoration-none">{{ $vendor->store_name }}</a>
                                        </td>
                                        <td><small>{{ $vendor->user->name ?? 'N/A' }}</small></td>
                                        <td>
                                            @php
                                                $badgeColor = $vendor->status === 'approved' ? 'success' : ($vendor->status === 'pending' ? 'warning' : 'danger');
                                            @endphp
                                            <span class="badge bg-{{ $badgeColor }} badge-status">{{ ucfirst($vendor->status) }}</span>
                                        </td>
                                        <td><small>{{ $vendor->created_at->format('M d, Y') }}</small></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center py-4 text-muted">No vendors yet</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const salesCtx = document.getElementById('salesChart')?.getContext('2d');
        if (salesCtx) {
            new Chart(salesCtx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($chartLabels ?? ['Jan','Feb','Mar','Apr','May','Jun']) !!},
                    datasets: [{
                        label: 'Sales',
                        data: {!! json_encode($chartData ?? [0,0,0,0,0,0]) !!},
                        borderColor: '#0d9488',
                        backgroundColor: 'rgba(13,148,136,.1)',
                        fill: true,
                        tension: .4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, grid: { color: '#f0f0f0' } }, x: { grid: { display: false } } }
                }
            });
        }

        const orderCtx = document.getElementById('orderStatusChart')?.getContext('2d');
        if (orderCtx) {
            new Chart(orderCtx, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode(['Pending','Processing','Shipped','Delivered','Cancelled']) !!},
                    datasets: [{
                        data: {!! json_encode([$orderStats['pending'] ?? 0, $orderStats['processing'] ?? 0, $orderStats['shipped'] ?? 0, $orderStats['delivered'] ?? 0, $orderStats['cancelled'] ?? 0]) !!},
                        backgroundColor: ['#d97706','#14b8a6','#0d9488','#059669','#dc2626']
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    cutout: '70%'
                }
            });
        }
    </script>
@endsection
