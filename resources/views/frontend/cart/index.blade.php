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
                                            <tr data-item-id="{{ $item->id }}">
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
                                                <td class="fw-bold item-subtotal">{{ number_format($item->total, 2) }} {{ config('settings.currency', 'USD') }}</td>
                                                <td>
                                                    <button type="button" class="btn btn-sm btn-outline-danger remove-item" data-item-id="{{ $item->id }}"><i class="fas fa-times"></i></button>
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
                                <button type="button" class="btn btn-outline-danger btn-sm" id="clearCartBtn">
                                    <i class="fas fa-trash me-1"></i>Clear Cart
                                </button>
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
                                        <td class="text-end pe-0 fw-semibold cart-subtotal">{{ number_format($subtotal, 2) }} {{ config('settings.currency', 'USD') }}</td>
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
                                        <td class="text-end pe-0 cart-tax">{{ number_format($tax, 2) }} {{ config('settings.currency', 'USD') }}</td>
                                    </tr>
                                    <tr class="border-top">
                                        <td class="ps-0 fw-bold fs-5">Total</td>
                                        <td class="text-end pe-0 fw-bold fs-5 cart-total" style="color:#0d9488;">{{ number_format($total, 2) }} {{ config('settings.currency', 'USD') }}</td>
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
        function formatCurrency(amount) {
            return amount.toFixed(2) + ' {{ config('settings.currency', 'USD') }}';
        }

        function updateCartSummary(data) {
            if (data.cart_count !== undefined) {
                if (typeof updateCartBadge === 'function') {
                    updateCartBadge(data.cart_count);
                } else {
                    $('#cartCount').text(data.cart_count).toggleClass('d-none', data.cart_count === 0);
                }
            }
            if (data.session_id) {
                localStorage.setItem('cart_session_id', data.session_id);
            }
            if (data.subtotal !== undefined) {
                $('.cart-subtotal').text(formatCurrency(data.subtotal));
            }
            if (data.tax !== undefined) {
                $('.cart-tax').text(formatCurrency(data.tax));
            }
            if (data.total !== undefined) {
                $('.cart-total').text(formatCurrency(data.total));
            }
            if (data.items) {
                data.items.forEach(function (item) {
                    var row = $('tr[data-item-id="' + item.id + '"]');
                    if (row.length) {
                        row.find('.item-subtotal').text(formatCurrency(item.subtotal));
                        row.find('.cart-qty').val(item.quantity);
                    }
                });
            }
            if (data.empty) {
                $('.row.g-4').html(
                    '<div class="text-center py-5">' +
                    '<i class="fas fa-shopping-cart text-muted" style="font-size:5rem;"></i>' +
                    '<h4 class="mt-3">Your Cart is Empty</h4>' +
                    '<p class="text-muted">Looks like you haven\'t added any items yet.</p>' +
                    '<a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">' +
                    '<i class="fas fa-shopping-bag me-2"></i>Start Shopping</a></div>'
                );
            }
        }

        $(document).on('click', '.update-cart', function () {
            var btn = $(this);
            var itemId = btn.data('item-id');
            var action = btn.data('action');
            var input = $('.cart-qty[data-item-id="' + itemId + '"]');
            var currentQty = parseInt(input.val());

            var newQty = action === 'increase' ? currentQty + 1 : Math.max(1, currentQty - 1);
            if (newQty === currentQty) return;

            input.val(newQty);

            $.ajax({
                url: '{{ route('cart.update', ':id') }}'.replace(':id', itemId),
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    quantity: newQty
                },
                success: function (res) {
                    updateCartSummary(res);
                    toastSuccess(res.message);
                },
                error: function (xhr) {
                    input.val(currentQty);
                    toastError(xhr.responseJSON?.message || 'Failed to update cart');
                }
            });
        });

        $(document).on('click', '.remove-item', function () {
            var btn = $(this);
            var itemId = btn.data('item-id');
            var row = btn.closest('tr');

            $.ajax({
                url: '{{ route('cart.remove', ':id') }}'.replace(':id', itemId),
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                },
                success: function (res) {
                    row.fadeOut(300, function () {
                        $(this).remove();
                        updateCartSummary(res);
                    });
                    toastSuccess(res.message);
                },
                error: function (xhr) {
                    toastError(xhr.responseJSON?.message || 'Failed to remove item');
                }
            });
        });

        $(document).on('click', '#clearCartBtn', function () {
            if (!confirm('Are you sure you want to clear your cart?')) return;

            $.ajax({
                url: '{{ route('cart.clear') }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                },
                success: function (res) {
                    updateCartSummary(res);
                    toastSuccess(res.message);
                },
                error: function () {
                    toastError('Failed to clear cart');
                }
            });
        });
    </script>
@endpush
