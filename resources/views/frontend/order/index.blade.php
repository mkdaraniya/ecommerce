@extends('layouts.frontend')

@section('title', 'My Orders - '.config('app.name'))

@section('content')
    @include('frontend.partials.breadcrumb', ['items' => [
        ['label' => 'My Account', 'url' => route('customer.dashboard')],
        ['label' => 'Orders']
    ]])

    <section class="py-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-0">
                            <div class="list-group list-group-flush">
                                <a href="{{ route('customer.dashboard') }}" class="list-group-item list-group-item-action">Dashboard</a>
                                <a href="{{ route('customer.orders.index') }}" class="list-group-item list-group-item-action active">My Orders</a>
                                <a href="{{ route('customer.profile') }}" class="list-group-item list-group-item-action">My Profile</a>
                                <a href="{{ route('customer.profile') }}" class="list-group-item list-group-item-action">Addresses</a>
                                <a href="{{ route('customer.wishlist') }}" class="list-group-item list-group-item-action">Wishlist</a>
                                <a href="{{ route('compare.index') }}" class="list-group-item list-group-item-action">Compare</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-9">
                    <h4 class="fw-bold mb-4">My Orders</h4>

                    @if(isset($orders) && $orders->count() > 0)
                        @foreach($orders as $order)
                            <div class="card border-0 shadow-sm mb-3">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-md-3">
                                            <small class="text-muted d-block">Order Number</small>
                                            <span class="fw-bold">#{{ $order->order_number }}</span>
                                        </div>
                                        <div class="col-md-2">
                                            <small class="text-muted d-block">Date</small>
                                            <span>{{ $order->created_at->format('M d, Y') }}</span>
                                        </div>
                                        <div class="col-md-2">
                                            <small class="text-muted d-block">Items</small>
                                            <span>{{ $order->items->count() }} item(s)</span>
                                        </div>
                                        <div class="col-md-2">
                                            <small class="text-muted d-block">Total</small>
                                            <span class="fw-bold">{{ number_format($order->total, 2) }} {{ config('settings.currency', 'USD') }}</span>
                                        </div>
                                        <div class="col-md-2">
                                            <small class="text-muted d-block">Status</small>
                                            @php
                                                $statusColors = [
                                                    'pending' => 'warning',
                                                    'confirmed' => 'info',
                                                    'processing' => 'info',
                                                    'packed' => 'primary',
                                                    'shipped' => 'primary',
                                                    'delivered' => 'success',
                                                    'cancelled' => 'danger',
                                                    'returned' => 'warning',
                                                    'refunded' => 'secondary',
                                                    'failed' => 'danger',
                                                ];
                                            @endphp
                                            <span class="badge bg-{{ $statusColors[$order->status] ?? 'secondary' }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </div>
                                        <div class="col-md-1 text-end">
                                            <a href="{{ route('customer.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <div class="mt-3">
                            {{ $orders->links('frontend.partials.pagination') }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-box-open text-muted" style="font-size:4rem;"></i>
                            <h5 class="mt-3">No Orders Yet</h5>
                            <p class="text-muted">You haven't placed any orders yet.</p>
                            <a href="{{ route('products.index') }}" class="btn btn-primary">Start Shopping</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
