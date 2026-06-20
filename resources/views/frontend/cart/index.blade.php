@extends('layouts.frontend')

@section('title', 'Shopping Cart - '.config('app.name'))

@section('content')
    @include('frontend.partials.breadcrumb', ['items' => [['label' => 'Cart']]])

    <section class="py-4">
        <div class="container">
            <h3 class="fw-bold mb-4">Shopping Cart</h3>

            @if($cartItems && $cartItems->count() > 0)
                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm">
                            <div class="table-responsive">
                                <table class="table table-align-middle mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th style="width:80px;"></th>
                                            <th>Product</th>
                                            <th style="width:120px;">Price</th>
                                            <th style="width:150px;">Quantity</th>
                                            <th style="width:120px;">Subtotal</th>
                                            <th style="width:40px;"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($cartItems as $item)
                                            <tr>
                                                <td>
                                                    <img src="{{ imageUrl($item->product->featured_image, 'product') }}" alt="{{ $item->product->name }}" class="rounded" style="width:60px;height:60px;object-fit:cover;">
                                                </td>
                                                <td>
                                                    <h6 class="mb-0">
                                                        <a href="{{ route('products.show', $item->product->slug) }}" class="text-decoration-none text-dark">{{ $item->product->name }}</a>
                                                    </h6>
                                                    <small class="text-muted">
                                                        @if($item->attributes)
                                                            @foreach($item->attributes as $attrName => $attrValue)
                                                                {{ $attrName }}: {{ $attrValue }}
                                                            @endforeach
                                                        @endif
                                                    </small>
                                                </td>
                                                <td class="fw-semibold">{{ number_format($item->price, 2) }} {{ config('settings.currency', 'USD') }}</td>
                                                <td>
                                                    <div class="input-group input-group-sm" style="max-width:120px;">
                                                        <button class="btn btn-outline-secondary update-cart" data-item-id="{{ $item->id }}" data-action="decrease">-</button>
                                                        <input type="number" class="form-control text-center cart-qty" value="{{ $item->quantity }}" min="1" data-item-id="{{ $item->id }}" readonly>
                                                        <button class="btn btn-outline-secondary update-cart" data-item-id="{{ $item->id }}" data-action="increase">+</button>
                                                    </div>
                                                </td>
                                                <td class="fw-bold">{{ number_format($item->price * $item->quantity, 2) }} {{ config('settings.currency', 'USD') }}</td>
                                                <td>
                                                    <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-times"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-footer bg-white d-flex justify-content-between">
                                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-arrow-left me-1"></i>Continue Shopping
                                </a>
                                <form action="{{ route('cart.index') }}" method="GET" class="d-inline">
                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="event.preventDefault(); toastInfo('Clear cart feature is coming soon.');">
                                        <i class="fas fa-trash me-1"></i>Clear Cart
                                    </button>
                                </form>
                            </div>
                        </div>

                        @if($savedForLater && $savedForLater->count() > 0)
                            <div class="card border-0 shadow-sm mt-4">
                                <div class="card-header bg-white">
                                    <h6 class="mb-0 fw-bold"><i class="far fa-clock me-2"></i>Save for Later ({{ $savedForLater->count() }})</h6>
                                </div>
                                <div class="card-body">
                                    @foreach($savedForLater as $item)
                                        <div class="d-flex align-items-center gap-3 mb-3">
                                            <img src="{{ imageUrl($item->product->featured_image, 'product') }}" class="rounded" style="width:50px;height:50px;object-fit:cover;">
                                            <div class="flex-grow-1">
                                                <h6 class="mb-0 small">{{ $item->product->name }}</h6>
                                                <small class="text-muted">{{ number_format($item->price, 2) }} {{ config('settings.currency', 'USD') }}</small>
                                            </div>
                                            <form action="{{ route('cart.add') }}" method="POST" class="d-inline">
                                                @csrf
                                                <button class="btn btn-sm btn-teal" style="background:#0d9488;color:#fff;"><i class="fas fa-shopping-cart me-1"></i>Move to Cart</button>
                                            </form>
                                            <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-header bg-white">
                                <h6 class="mb-0 fw-bold">Have a Coupon?</h6>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('cart.coupon.apply') }}" method="POST" class="input-group">
                                    @csrf
                                    <input type="text" name="coupon_code" class="form-control" placeholder="Enter coupon code">
                                    <button type="submit" class="btn btn-teal" style="background:#0d9488;color:#fff;">Apply</button>
                                </form>
                                @if(session('coupon'))
                                    <div class="alert alert-success mt-2 mb-0 py-2 small">
                                        <i class="fas fa-check-circle me-1"></i>Coupon applied!
                                        <form action="{{ route('cart.coupon.remove') }}" method="POST" class="d-inline">
                                            @csrf
                                            <button class="btn btn-sm btn-link text-danger p-0 ms-2"><i class="fas fa-times"></i></button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white">
                                <h6 class="mb-0 fw-bold">Cart Total</h6>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless mb-0">
                                    <tr>
                                        <td class="ps-0">Subtotal</td>
                                        <td class="text-end pe-0 fw-semibold">{{ number_format($subtotal, 2) }} {{ config('settings.currency', 'USD') }}</td>
                                    </tr>
                                    @if(session('coupon'))
                                        <tr>
                                            <td class="ps-0">Discount</td>
                                            <td class="text-end pe-0 text-success">-{{ number_format(session('coupon')['discount'] ?? 0, 2) }} {{ config('settings.currency', 'USD') }}</td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <td class="ps-0">Shipping</td>
                                        <td class="text-end pe-0">Calculated at checkout</td>
                                    </tr>
                                    <tr>
                                        <td class="ps-0">Tax</td>
                                        <td class="text-end pe-0">{{ number_format($tax, 2) }} {{ config('settings.currency', 'USD') }}</td>
                                    </tr>
                                    <tr class="border-top">
                                        <td class="ps-0 fw-bold fs-5">Total</td>
                                        <td class="text-end pe-0 fw-bold fs-5" style="color:#0d9488;">{{ number_format($total, 2) }} {{ config('settings.currency', 'USD') }}</td>
                                    </tr>
                                </table>
                                <a href="{{ route('checkout.index') }}" class="btn btn-teal w-100 btn-lg mt-3" style="background:#0d9488;color:#fff;">
                                    <i class="fas fa-lock me-2"></i>Proceed to Checkout
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-shopping-cart text-muted" style="font-size:5rem;"></i>
                    <h4 class="mt-3">Your Cart is Empty</h4>
                    <p class="text-muted">Looks like you haven't added any items yet.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-shopping-bag me-2"></i>Start Shopping
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.update-cart').forEach(btn => {
            btn.addEventListener('click', function() {
                let itemId = this.dataset.itemId;
                let action = this.dataset.action;
                let input = document.querySelector(`.cart-qty[data-item-id="${itemId}"]`);
                let currentQty = parseInt(input.value);

                if (action === 'increase') {
                    input.value = currentQty + 1;
                } else if (action === 'decrease' && currentQty > 1) {
                    input.value = currentQty - 1;
                }

                fetch('{{ route('cart.update', ['id' => 'REPLACE_ID']) }}'.replace('REPLACE_ID', itemId), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        item_id: itemId,
                        quantity: parseInt(input.value)
                    })
                }).then(res => res.json()).then(data => {
                    if (data.success) location.reload();
                });
            });
        });
    </script>
@endpush
