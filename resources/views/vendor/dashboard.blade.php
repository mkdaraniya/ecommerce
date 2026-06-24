@extends('layouts.vendor')

@section('title', 'Dashboard')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center">
    <div>
        <h4 class="fw-bold mb-0">Dashboard</h4>
        <small class="text-muted">Welcome back, {{ Auth::user()->name }}</small>
    </div>
    @if(isset($vendor) && $vendor->slug)
        <a href="{{ route('vendors.show', $vendor->slug) }}" class="btn btn-outline-primary btn-sm" target="_blank">
            <i class="bi bi-box-arrow-up-right me-1"></i>View Store
        </a>
    @endif
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card-vendor bg-primary text-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-semibold">Total Revenue</h6>
                    <h3 class="fw-bold mb-0">{{ number_format($stats['total_revenue'] ?? 0, 2) }}</h3>
                </div>
                <i class="bi bi-currency-dollar fs-2 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card-vendor bg-success text-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-semibold">Total Orders</h6>
                    <h3 class="fw-bold mb-0">{{ $stats['total_orders'] ?? 0 }}</h3>
                </div>
                <i class="bi bi-truck fs-2 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card-vendor bg-info text-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-semibold">Total Products</h6>
                    <h3 class="fw-bold mb-0">{{ $stats['total_products'] ?? 0 }}</h3>
                </div>
                <i class="bi bi-box fs-2 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card-vendor bg-warning text-white p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-semibold">Pending Orders</h6>
                    <h3 class="fw-bold mb-0">{{ $stats['pending_orders'] ?? 0 }}</h3>
                </div>
                <i class="bi bi-clock fs-2 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card card-vendor">
            <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Recent Orders</h6></div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($recentOrders ?? [] as $order)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <a href="{{ route('vendor.orders.show', $order->id) }}" class="text-decoration-none fw-semibold">#{{ $order->id }}</a>
                                <small class="text-muted ms-2">{{ $order->created_at->diffForHumans() }}</small>
                            </div>
                            <span class="badge bg-{{ $order->status === 'delivered' ? 'success' : ($order->status === 'pending' ? 'warning' : 'info') }} badge-status">{{ ucfirst($order->status) }}</span>
                        </div>
                    @empty
                        <div class="list-group-item text-muted text-center py-3">No recent orders</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-vendor">
            <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Recent Reviews</h6></div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($recentReviews ?? [] as $review)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <small class="fw-semibold">{{ $review->user->name ?? 'Anonymous' }}</small>
                                <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                            </div>
                            <div>
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }} text-warning" style="font-size:12px;"></i>
                                @endfor
                            </div>
                            <small class="text-muted">{{ Str::limit($review->comment, 100) }}</small>
                        </div>
                    @empty
                        <div class="list-group-item text-muted text-center py-3">No recent reviews</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
