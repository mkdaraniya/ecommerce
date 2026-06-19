@extends('layouts.frontend')

@section('title', 'My Dashboard - '.config('app.name'))

@section('content')
    @include('frontend.partials.breadcrumb', ['items' => [['label' => 'Dashboard']]])

    <section class="py-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 mb-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="avatar bg-primary text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:80px;height:80px;font-size:2rem;">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <h5 class="fw-bold mb-0">{{ Auth::user()->name }}</h5>
                            <small class="text-muted">{{ Auth::user()->email }}</small>
                        </div>
                        <div class="list-group list-group-flush">
                            <a href="{{ route('frontend.account.dashboard') }}" class="list-group-item list-group-item-action active">
                                <i class="fas fa-columns me-2"></i>Dashboard
                            </a>
                            <a href="{{ route('frontend.order.index') }}" class="list-group-item list-group-item-action">
                                <i class="fas fa-box me-2"></i>My Orders
                            </a>
                            <a href="{{ route('frontend.account.profile') }}" class="list-group-item list-group-item-action">
                                <i class="fas fa-user me-2"></i>My Profile
                            </a>
                            <a href="{{ route('frontend.account.addresses') }}" class="list-group-item list-group-item-action">
                                <i class="fas fa-address-book me-2"></i>Addresses
                            </a>
                            <a href="{{ route('frontend.wishlist.index') }}" class="list-group-item list-group-item-action">
                                <i class="fas fa-heart me-2"></i>Wishlist
                            </a>
                            <a href="{{ route('frontend.compare.index') }}" class="list-group-item list-group-item-action">
                                <i class="fas fa-sync-alt me-2"></i>Compare
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-9">
                    <h4 class="fw-bold mb-4">My Dashboard</h4>

                    <div class="row g-3 mb-4">
                        <div class="col-md-3 col-6">
                            <div class="card border-0 shadow-sm text-center p-3">
                                <h3 class="fw-bold text-primary mb-0">{{ $ordersCount ?? 0 }}</h3>
                                <small class="text-muted">Total Orders</small>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="card border-0 shadow-sm text-center p-3">
                                <h3 class="fw-bold text-success mb-0">{{ $wishlistCount ?? 0 }}</h3>
                                <small class="text-muted">Wishlist Items</small>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="card border-0 shadow-sm text-center p-3">
                                <h3 class="fw-bold text-info mb-0">{{ $addressCount ?? 0 }}</h3>
                                <small class="text-muted">Saved Addresses</small>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="card border-0 shadow-sm text-center p-3">
                                <h3 class="fw-bold text-warning mb-0">{{ $pendingOrders ?? 0 }}</h3>
                                <small class="text-muted">Pending Orders</small>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 fw-bold">Recent Orders</h6>
                            <a href="{{ route('frontend.order.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                        </div>
                        <div class="card-body p-0">
                            @if(isset($recentOrders) && $recentOrders->count() > 0)
                                <div class="table-responsive">
                                    <table class="table mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th>Order</th>
                                                <th>Date</th>
                                                <th>Items</th>
                                                <th>Total</th>
                                                <th>Status</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($recentOrders as $order)
                                                <tr>
                                                    <td class="fw-semibold">#{{ $order->order_number }}</td>
                                                    <td><small>{{ $order->created_at->format('M d, Y') }}</small></td>
                                                    <td>{{ $order->items->count() }}</td>
                                                    <td class="fw-semibold">{{ number_format($order->total, 2) }} {{ config('settings.currency', 'USD') }}</td>
                                                    <td>
                                                        @php $colors = ['pending'=>'warning','processing'=>'info','shipped'=>'primary','delivered'=>'success','cancelled'=>'danger']; @endphp
                                                        <span class="badge bg-{{ $colors[$order->status] ?? 'secondary' }}">{{ ucfirst($order->status) }}</span>
                                                    </td>
                                                    <td><a href="{{ route('frontend.order.show', $order->id) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></a></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <p class="text-muted mb-0">No orders yet.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white">
                                    <h6 class="mb-0 fw-bold"><i class="fas fa-user me-2"></i>Profile Info</h6>
                                </div>
                                <div class="card-body small">
                                    <p class="mb-1"><strong>Name:</strong> {{ Auth::user()->name }}</p>
                                    <p class="mb-1"><strong>Email:</strong> {{ Auth::user()->email }}</p>
                                    <p class="mb-1"><strong>Phone:</strong> {{ Auth::user()->phone ?? 'N/A' }}</p>
                                    <p class="mb-0"><strong>Member Since:</strong> {{ Auth::user()->created_at->format('M d, Y') }}</p>
                                    <a href="{{ route('frontend.account.profile') }}" class="btn btn-sm btn-outline-primary mt-2">Edit Profile</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-white">
                                    <h6 class="mb-0 fw-bold"><i class="fas fa-address-book me-2"></i>Addresses</h6>
                                </div>
                                <div class="card-body small">
                                    @if(isset($addresses) && $addresses->count() > 0)
                                        @foreach($addresses->take(2) as $address)
                                            <p class="mb-1">
                                                <strong>{{ $address->label ?? 'Address' }}</strong>
                                                @if($address->is_default)<span class="badge bg-success ms-1">Default</span>@endif
                                                <br>{{ $address->address_line1 }}, {{ $address->city }}, {{ $address->state }}
                                            </p>
                                        @endforeach
                                    @else
                                        <p class="text-muted mb-0">No addresses saved.</p>
                                    @endif
                                    <a href="{{ route('frontend.account.addresses') }}" class="btn btn-sm btn-outline-primary mt-2">Manage Addresses</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
