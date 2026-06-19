@extends('layouts.frontend')

@section('title', 'My Wishlist - '.config('app.name'))

@section('content')
    @include('frontend.partials.breadcrumb', ['items' => [
        ['label' => 'Dashboard', 'url' => route('customer.dashboard')],
        ['label' => 'Wishlist']
    ]])

    <section class="py-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 mb-4">
                    <div class="card border-0 shadow-sm">
                        <div class="list-group list-group-flush">
                            <a href="{{ route('customer.dashboard') }}" class="list-group-item list-group-item-action">Dashboard</a>
                            <a href="{{ route('customer.orders.index') }}" class="list-group-item list-group-item-action">My Orders</a>
                            <a href="{{ route('customer.profile') }}" class="list-group-item list-group-item-action">My Profile</a>
                            <a href="{{ route('customer.profile') }}" class="list-group-item list-group-item-action">Addresses</a>
                            <a href="{{ route('customer.wishlist') }}" class="list-group-item list-group-item-action active">Wishlist</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-9">
                    <h4 class="fw-bold mb-4">My Wishlist ({{ $wishlistItems->count() ?? 0 }})</h4>

                    @if(isset($wishlistItems) && $wishlistItems->count() > 0)
                        <div class="row g-3">
                            @foreach($wishlistItems as $item)
                                <div class="col-6 col-md-4">
                                    <div class="card border-0 shadow-sm h-100">
                                        <div class="position-relative">
                                            <a href="{{ route('products.show', $item->product->slug) }}">
                                                <img src="{{ asset($item->product->featured_image ?? 'images/placeholder.png') }}"
                                                     class="card-img-top" alt="{{ $item->product->name }}"
                                                     style="height:200px;object-fit:cover;">
                                            </a>
                                            <form action="{{ route('customer.wishlist.toggle', $item->product->id) }}" method="POST" class="position-absolute top-0 end-0 m-2">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm rounded-circle" style="width:32px;height:32px;">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        </div>
                                        <div class="card-body d-flex flex-column">
                                            <h6 class="card-title small mb-1">
                                                <a href="{{ route('products.show', $item->product->slug) }}" class="text-dark text-decoration-none">
                                                    {{ $item->product->name }}
                                                </a>
                                            </h6>
                                            <div class="mb-2">
                                                <span class="fw-bold text-primary">{{ number_format($item->product->selling_price, 2) }} {{ config('settings.currency', 'USD') }}</span>
                                                @if($item->product->compare_price)
                                                    <span class="text-muted text-decoration-line-through small ms-1">{{ number_format($item->product->compare_price, 2) }} {{ config('settings.currency', 'USD') }}</span>
                                                @endif
                                            </div>
                                            <div class="mt-auto">
                                                <form action="{{ route('cart.add') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $item->product->id }}">
                                                    <input type="hidden" name="quantity" value="1">
                                                    <button type="submit" class="btn btn-primary btn-sm w-100">
                                                        <i class="fas fa-shopping-cart me-1"></i>Add to Cart
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="far fa-heart text-muted" style="font-size:4rem;"></i>
                            <h5 class="mt-3">Your Wishlist is Empty</h5>
                            <p class="text-muted">Save your favorite items to your wishlist.</p>
                            <a href="{{ route('products.index') }}" class="btn btn-primary">
                                <i class="fas fa-shopping-bag me-2"></i>Browse Products
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
