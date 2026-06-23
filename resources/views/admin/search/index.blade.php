@extends('layouts.admin')

@section('title', 'Search Results')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">Search Results for "{{ $keyword }}"</h4>
    <small class="text-muted">Showing results across all modules</small>
</div>

@if($products->isEmpty() && $users->isEmpty() && $orders->isEmpty() && $vendors->isEmpty())
    <div class="card card-dashboard">
        <div class="card-body text-center py-5">
            <i class="bi bi-search text-muted" style="font-size:3rem;"></i>
            <p class="mt-3 text-muted">No results found for "{{ $keyword }}"</p>
        </div>
    </div>
@else
    @if($products->isNotEmpty())
        <div class="card card-dashboard mb-3">
            <div class="card-header bg-white">
                <h6 class="mb-0 fw-bold">Products ({{ $products->count() }})</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-admin mb-0">
                    <thead>
                        <tr><th>Product</th><th>SKU</th><th>Price</th><th>Vendor</th></tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="text-decoration-none fw-semibold">
                                        <img src="{{ $product->default_image ?: imageUrl(null, 'product') }}" style="width:30px;height:30px;object-fit:cover;" class="rounded me-2">
                                        {{ $product->name }}
                                    </a>
                                </td>
                                <td>{{ $product->sku ?? '-' }}</td>
                                <td>{{ number_format($product->price, 2) }}</td>
                                <td>{{ $product->vendor->store_name ?? 'Admin' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if($users->isNotEmpty())
        <div class="card card-dashboard mb-3">
            <div class="card-header bg-white">
                <h6 class="mb-0 fw-bold">Users ({{ $users->count() }})</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-admin mb-0">
                    <thead>
                        <tr><th>Name</th><th>Email</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.users.edit', $user->id) }}" class="text-decoration-none fw-semibold">
                                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center me-1" style="width:28px;height:28px;font-size:11px;">{{ substr($user->name, 0, 1) }}</div>
                                        {{ $user->name }}
                                    </a>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td><span class="badge bg-{{ $user->status === 'active' ? 'success' : ($user->status === 'suspended' ? 'danger' : 'secondary') }} badge-status">{{ ucfirst($user->status) }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if($orders->isNotEmpty())
        <div class="card card-dashboard mb-3">
            <div class="card-header bg-white">
                <h6 class="mb-0 fw-bold">Orders ({{ $orders->count() }})</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-admin mb-0">
                    <thead>
                        <tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="text-decoration-none fw-semibold">{{ $order->order_number }}</a>
                                </td>
                                <td>{{ $order->user->name ?? 'Guest' }}</td>
                                <td>{{ number_format($order->total, 2) }}</td>
                                <td><span class="badge bg-info badge-status">{{ $order->status }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if($vendors->isNotEmpty())
        <div class="card card-dashboard mb-3">
            <div class="card-header bg-white">
                <h6 class="mb-0 fw-bold">Vendors ({{ $vendors->count() }})</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-admin mb-0">
                    <thead>
                        <tr><th>Store</th><th>Email</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @foreach($vendors as $vendor)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.vendors.show', $vendor->id) }}" class="text-decoration-none fw-semibold">{{ $vendor->store_name }}</a>
                                </td>
                                <td>{{ $vendor->email }}</td>
                                <td><span class="badge bg-{{ $vendor->status === 'approved' ? 'success' : ($vendor->status === 'pending' ? 'warning' : ($vendor->status === 'suspended' ? 'danger' : 'secondary')) }} badge-status">{{ ucfirst($vendor->status) }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endif
@endsection
