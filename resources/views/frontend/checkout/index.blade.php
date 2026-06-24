@extends('layouts.frontend')

@section('title', 'Checkout - '.config('app.name'))

@section('content')
    @include('frontend.partials.breadcrumb', ['items' => [
        ['label' => 'Cart', 'url' => route('cart.index')],
        ['label' => 'Checkout']
    ]])

    <section class="py-4">
        <div class="container">
            <h3 class="fw-bold mb-4">Checkout</h3>

            <form action="{{ route('checkout.process') }}" method="POST" id="checkoutForm" novalidate>
                @csrf

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-header bg-white">
                                <h6 class="mb-0 fw-bold"><i class="fas fa-map-marker-alt me-2"></i>Shipping Address</h6>
                            </div>
                            <div class="card-body">
                                @auth
                                    @if(auth()->user()->addresses->count() > 0)
                                        <div id="savedAddressesSection">
                                            <div class="row g-3 mb-3">
                                                @foreach(auth()->user()->addresses as $address)
                                                    <div class="col-md-6">
                                                        <div class="form-check saved-address-card">
                                                            <input class="form-check-input" type="radio" name="shipping_address_id" value="{{ $address->id }}"
                                                                id="address_{{ $address->id }}" {{ $address->is_default ? 'checked' : '' }}>
                                                            <label class="form-check-label w-100" for="address_{{ $address->id }}">
                                                                <div class="border rounded p-3 {{ $address->is_default ? 'border-success' : '' }}">
                                                                    @if($address->is_default)
                                                                        <span class="badge bg-success mb-1">Default</span>
                                                                    @endif
                                                                    <strong>{{ $address->label ?? 'Address' }}</strong><br>
                                                                    <small>{{ $address->address_line1 }}<br>
                                                                    {{ $address->city }}, {{ $address->state }} {{ $address->zip }}<br>
                                                                    {{ $address->country }}<br>
                                                                    Phone: {{ $address->phone }}</small>
                                                                </div>
                                                            </label>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <button type="button" class="btn btn-outline-primary btn-sm" id="showNewAddressBtn">
                                                <i class="fas fa-plus me-1"></i>Add New Address
                                            </button>
                                        </div>
                                    @endif
                                @endauth

                                @php
                                    $hasSavedAddresses = auth()->check() && auth()->user()->addresses->count() > 0;
                                @endphp

                                <div id="newAddressSection" @if($hasSavedAddresses) style="display:none;" @endif>
                                    @if($hasSavedAddresses)
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h6 class="mb-0 fw-bold">New Address</h6>
                                            <button type="button" class="btn btn-outline-secondary btn-sm" id="backToSavedBtn">
                                                <i class="fas fa-arrow-left me-1"></i>Use Saved Address
                                            </button>
                                        </div>
                                    @endif
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label small">First Name *</label>
                                            <input type="text" name="shipping_first_name" class="form-control" value="{{ auth()->user()->name ?? '' }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small">Last Name *</label>
                                            <input type="text" name="shipping_last_name" class="form-control">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small">Email *</label>
                                            <input type="email" name="shipping_email" class="form-control" value="{{ auth()->user()->email ?? '' }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small">Phone *</label>
                                            <input type="tel" name="shipping_phone" class="form-control">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label small">Address Line 1 *</label>
                                            <input type="text" name="shipping_address_line1" class="form-control">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label small">Address Line 2</label>
                                            <input type="text" name="shipping_address_line2" class="form-control">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small">City *</label>
                                            <input type="text" name="shipping_city" class="form-control">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small">State *</label>
                                            <input type="text" name="shipping_state" class="form-control">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small">ZIP Code *</label>
                                            <input type="text" name="shipping_zip" class="form-control">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small">Country *</label>
                                            <select name="shipping_country" class="form-select">
                                                <option value="">Select Country</option>
                                                <option value="US">United States</option>
                                                <option value="CA">Canada</option>
                                                <option value="UK">United Kingdom</option>
                                                <option value="IN">India</option>
                                                <option value="AU">Australia</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-check mt-4">
                                                <input class="form-check-input" type="checkbox" name="save_address" id="saveAddress" checked>
                                                <label class="form-check-label small" for="saveAddress">Save this address</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-header bg-white">
                                <h6 class="mb-0 fw-bold"><i class="fas fa-truck me-2"></i>Shipping Method</h6>
                            </div>
                            <div class="card-body">
                                @php $shippingMethods = $shippingMethods ?? collect(); @endphp
                                @foreach($shippingMethods as $method)
                                    @php $baseRate = $method->rates->first()?->base_rate ?? 0; @endphp
                                    <div class="form-check mb-2">
                                        <input class="form-check-input shipping-method" type="radio" name="shipping_method_id" value="{{ $method->id }}"
                                            id="shipping_{{ $method->id }}" {{ $loop->first ? 'checked' : '' }}
                                            data-price="{{ $baseRate }}">
                                        <label class="form-check-label d-flex justify-content-between" for="shipping_{{ $method->id }}">
                                            <span>
                                                <strong>{{ $method->name }}</strong><br>
                                                <small class="text-muted">{{ $method->description ?? ($baseRate > 0 ? 'Calculated at checkout' : 'Free shipping') }}</small>
                                            </span>
                                            <span class="fw-semibold">
                                                @if($baseRate > 0)
                                                    {{ number_format($baseRate, 2) }} {{ config('settings.currency', 'USD') }}
                                                @else
                                                    Free
                                                @endif
                                            </span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-header bg-white">
                                <h6 class="mb-0 fw-bold"><i class="fas fa-credit-card me-2"></i>Payment Method</h6>
                            </div>
                            <div class="card-body">
                                @php
                                    $paymentMethods = [
                                        ['id' => 'stripe', 'name' => 'Credit/Debit Card', 'icon' => 'fab fa-cc-stripe'],
                                        ['id' => 'paypal', 'name' => 'PayPal', 'icon' => 'fab fa-paypal'],
                                        ['id' => 'cod', 'name' => 'Cash on Delivery', 'icon' => 'fas fa-money-bill-wave'],
                                        ['id' => 'bank_transfer', 'name' => 'Bank Transfer', 'icon' => 'fas fa-university'],
                                    ];
                                @endphp
                                @foreach($paymentMethods as $method)
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" name="payment_method" value="{{ $method['id'] }}"
                                            id="payment_{{ $method['id'] }}" {{ $loop->first ? 'checked' : '' }}>
                                        <label class="form-check-label" for="payment_{{ $method['id'] }}">
                                            <i class="{{ $method['icon'] }} me-2"></i>{{ $method['name'] }}
                                        </label>
                                    </div>
                                @endforeach

                                <div id="stripeCardDetails" class="mt-3 p-3 bg-light rounded" style="display:none;">
                                    <div class="row g-2">
                                        <div class="col-12">
                                            <label class="form-label small">Card Number</label>
                                            <input type="text" class="form-control" placeholder="**** **** **** ****" id="cardNumber">
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label small">Expiry</label>
                                            <input type="text" class="form-control" placeholder="MM/YY" id="cardExpiry">
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label small">CVC</label>
                                            <input type="text" class="form-control" placeholder="***" id="cardCvc">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="terms" id="termsCheck">
                            <label class="form-check-label small" for="termsCheck">
                                I agree to the <a href="#">Terms & Conditions</a> and <a href="#">Privacy Policy</a>
                            </label>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-header bg-white">
                                <h6 class="mb-0 fw-bold">Order Summary</h6>
                            </div>
                            <div class="card-body">
                                @php $cartItems = $cart->items ?? collect(); @endphp
                                @foreach($cartItems as $item)
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <img src="{{ imageUrl($item->product?->featured_image, 'product') }}" class="rounded" style="width:40px;height:40px;object-fit:cover;">
                                        <div class="flex-grow-1 small">
                                            <span class="d-block">{{ $item->product?->name ?? 'Product' }}</span>
                                            @if($item->attributes)
                                                <small class="text-muted d-block">
                                                    @foreach($item->attributes as $attrName => $attrValue)
                                                        <span class="me-2">{{ $attrName }}: <strong>{{ $attrValue }}</strong></span>
                                                    @endforeach
                                                </small>
                                            @endif
                                            <span class="text-muted">Qty: {{ $item->quantity }}</span>
                                        </div>
                                        <span class="fw-semibold small">{{ number_format($item->price * $item->quantity, 2) }} {{ config('settings.currency', 'USD') }}</span>
                                    </div>
                                @endforeach

                                <hr>
                                <table class="table table-borderless mb-0 small">
                                    <tr>
                                        <td class="ps-0">Subtotal</td>
                                        <td class="text-end pe-0">{{ number_format($cart->subtotal ?? 0, 2) }} {{ config('settings.currency', 'USD') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="ps-0">Shipping</td>
                                        <td class="text-end pe-0 shipping-display">Calculated at checkout</td>
                                    </tr>
                                    <tr>
                                        <td class="ps-0">Tax</td>
                                        <td class="text-end pe-0">{{ number_format($cart->tax_total ?? 0, 2) }} {{ config('settings.currency', 'USD') }}</td>
                                    </tr>
                                    <tr class="border-top">
                                        <td class="ps-0 fw-bold">Total</td>
                                        <td class="text-end pe-0 fw-bold" style="color:#0d9488;" id="orderTotal">
                                            {{ number_format($cart->total ?? 0, 2) }} {{ config('settings.currency', 'USD') }}
                                        </td>
                                    </tr>
                                </table>

                                <div class="mt-3">
                                    <div class="input-group input-group-sm mb-2">
                                        <input type="text" name="coupon_code" class="form-control" placeholder="Coupon code">
                                        <button type="button" class="btn btn-outline-secondary apply-coupon-checkout">Apply</button>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-teal w-100 btn-lg mt-3" style="background:#0d9488;color:#fff;" id="placeOrderBtn">
                                    <i class="fas fa-lock me-2"></i>Place Order
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        var savedSection = document.getElementById('savedAddressesSection');
        var newSection = document.getElementById('newAddressSection');

        if (savedSection) {
            document.getElementById('showNewAddressBtn').addEventListener('click', function() {
                savedSection.style.display = 'none';
                newSection.style.display = 'block';
                document.querySelectorAll('input[name="shipping_address_id"]').forEach(function(r) { r.checked = false; });
            });

            document.getElementById('backToSavedBtn').addEventListener('click', function() {
                savedSection.style.display = 'block';
                newSection.style.display = 'none';
            });
        }

        document.querySelectorAll('.shipping-method').forEach(function(method) {
            method.addEventListener('change', function() {
                var price = parseFloat(this.dataset.price);
                var shippingDisplay = document.querySelector('.shipping-display');
                var orderTotal = document.getElementById('orderTotal');
                var baseTotal = {{ $cart->total ?? 0 }};

                if (price > 0) {
                    shippingDisplay.textContent = price.toFixed(2) + ' {{ config('settings.currency', 'USD') }}';
                    orderTotal.textContent = (baseTotal + price).toFixed(2) + ' {{ config('settings.currency', 'USD') }}';
                } else {
                    shippingDisplay.textContent = 'Free';
                    orderTotal.textContent = baseTotal.toFixed(2) + ' {{ config('settings.currency', 'USD') }}';
                }
            });
        });

        document.querySelectorAll('input[name="payment_method"]').forEach(function(method) {
            method.addEventListener('change', function() {
                document.getElementById('stripeCardDetails').style.display =
                    this.value === 'stripe' ? 'block' : 'none';
            });
        });
    </script>
@endpush
