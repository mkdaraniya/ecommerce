@extends('layouts.admin')

@section('title', $vendor->store_name)

@section('content')
    <div class="content-header d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-0">{{ $vendor->store_name }}</h4>
            <small class="text-muted">Vendor details and management</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.vendors.edit', $vendor->id) }}" class="btn btn-primary btn-sm">
                <i class="bi bi-pencil me-1"></i>Edit
            </a>
            <a href="{{ route('admin.vendors.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Back
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card card-dashboard text-center p-3">
                <h3 class="fw-bold text-primary mb-0">{{ $vendor->products_count ?? 0 }}</h3>
                <small class="text-muted">Products</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-dashboard text-center p-3">
                <h3 class="fw-bold text-success mb-0">{{ $vendor->orders_count ?? 0 }}</h3>
                <small class="text-muted">Orders</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-dashboard text-center p-3">
                <h3 class="fw-bold text-info mb-0">{{ config('settings.currency', 'USD') }}{{ number_format($vendor->total_revenue ?? 0, 2) }}</h3>
                <small class="text-muted">Revenue</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-dashboard text-center p-3">
                <h3 class="fw-bold text-warning mb-0">{{ number_format($vendor->avg_rating ?? 0, 1) }}</h3>
                <small class="text-muted">Rating</small>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card card-dashboard">
                <div class="card-header bg-white">
                    <h6 class="mb-0 fw-bold">Store Information</h6>
                </div>
                <div class="card-body small">
                    <table class="table table-borderless mb-0">
                        <tr><td class="ps-0 text-muted">Store Name</td><td class="pe-0 text-end fw-semibold">{{ $vendor->store_name }}</td></tr>
                        <tr><td class="ps-0 text-muted">Slug</td><td class="pe-0 text-end">{{ $vendor->slug }}</td></tr>
                        <tr><td class="ps-0 text-muted">Email</td><td class="pe-0 text-end">{{ $vendor->email }}</td></tr>
                        <tr><td class="ps-0 text-muted">Phone</td><td class="pe-0 text-end">{{ $vendor->phone ?? 'N/A' }}</td></tr>
                        <tr><td class="ps-0 text-muted">Status</td>
                            <td class="pe-0 text-end">
                                @php $colors = ['approved'=>'success','pending'=>'warning','rejected'=>'danger','suspended'=>'secondary']; @endphp
                                <span class="badge bg-{{ $colors[$vendor->status] ?? 'secondary' }}">{{ ucfirst($vendor->status) }}</span>
                            </td>
                        </tr>
                        <tr><td class="ps-0 text-muted">Joined</td><td class="pe-0 text-end">{{ $vendor->created_at->format('M d, Y') }}</td></tr>
                    </table>
                    @if($vendor->description)
                        <hr><p class="mb-0">{{ $vendor->description }}</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <ul class="nav nav-tabs mb-3" id="vendorTabs">
                <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#products">Products</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#orders">Orders</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#payouts">Payouts</button></li>
            </ul>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="products">
                    <div class="card card-dashboard">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-admin mb-0">
                                    <thead><tr><th>Product</th><th>Price</th><th>Stock</th><th>Status</th></tr></thead>
                                    <tbody>
                                        @forelse($vendor->products as $product)
                                            <tr>
                                                <td>{{ $product->name }}</td>
                                                <td>{{ number_format($product->selling_price, 2) }}</td>
                                                <td>{{ $product->stock }}</td>
                                                <td><span class="badge bg-{{ $product->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($product->status) }}</span></td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="4" class="text-center py-3 text-muted">No products</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="orders">
                    <div class="card card-dashboard">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-admin mb-0">
                                    <thead><tr><th>Order</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
                                    <tbody>
                                        @forelse($vendor->orders as $order)
                                            <tr>
                                                <td>#{{ $order->order_number }}</td>
                                                <td>{{ number_format($order->total, 2) }}</td>
                                                <td><span class="badge bg-{{ ['pending'=>'warning','processing'=>'info','shipped'=>'primary','delivered'=>'success','cancelled'=>'danger'][$order->status] ?? 'secondary' }}">{{ ucfirst($order->status) }}</span></td>
                                                <td>{{ $order->created_at->format('M d, Y') }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="4" class="text-center py-3 text-muted">No orders</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="payouts">
                    <div class="card card-dashboard">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-admin mb-0">
                                    <thead><tr><th>Amount</th><th>Method</th><th>Status</th><th>Date</th></tr></thead>
                                    <tbody>
                                        @forelse($vendor->payouts as $payout)
                                            <tr>
                                                <td>{{ number_format($payout->amount, 2) }}</td>
                                                <td>{{ $payout->method }}</td>
                                                <td><span class="badge bg-{{ $payout->status === 'completed' ? 'success' : 'warning' }}">{{ ucfirst($payout->status) }}</span></td>
                                                <td>{{ $payout->created_at->format('M d, Y') }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="4" class="text-center py-3 text-muted">No payouts</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
