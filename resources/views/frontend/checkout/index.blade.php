@extends('layouts.frontend')

@section('title', 'Checkout - '.config('app.name'))

@section('content')
    @include('frontend.partials.breadcrumb', ['items' => [
        ['label' => 'Cart', 'url' => route('frontend.cart.index')],
        ['label' => 'Checkout']
    ]])

    <section class="py-4">
        <div class="container">
            <h3 class="fw-bold mb-4">Checkout</h3>

            <form action="{{ route('frontend.checkout.place-order') }}" method="POST" id="checkoutForm">
                @csrf
                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-header bg-white">
                                <h6 class="mb-0 fw-bold"><i class="fas fa-map-marker-alt me-2"></i>Shipping Address</h6>
                            </div>
                            <div class="card-body">
                                @auth
                                    @if(auth()->user()->addresses->count() > 0)
                                        <div class="row g-3 mb-3">
                                            @foreach(auth()->user()->addresses as $address)
                                                <div class="col-md-6">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="address_id" value="{{ $address->id }}"
                                                            id="address_{{ $address->id }}" {{ $address->is_default ? 'checked' : '' }} required>
                                                        <label class="form-check-label" for="address_{{ $address->id }}">
                                                            <strong>{{ $address->label ?? 'Address' }}</strong><br>
                                                            <small>{{ $address->address_line1 }}<br>
                                                            {{ $address->city }}, {{ $address->state }} {{ $address->zip }}<br>
                                                            {{ $address->country }}<br>
                                                            Phone: {{ $address->phone }}</small>
                                                        </label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <hr>
                                    @endif
                                @endauth

                                <div id="newAddressForm">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label small">First Name *</label>
                                            <input type="text" name="shipping_first_name" class="form-control" value="{{ auth()->user()->name ?? '' }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small">Last Name *</label>
                                            <input type="text" name="shipping_last_name" class="form-control" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small">Email *</label>
                                            <input type="email" name="shipping_email" class="form-control" value="{{ auth()->user()->email ?? '' }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small">Phone *</label>
                                            <input type="tel" name="shipping_phone" class="form-control" required>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label small">Address Line 1 *</label>
                                            <input type="text" name="shipping_address_line1" class="form-control" required>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label small">Address Line 2</label>
                                            <input type="text" name="shipping_address_line2" class="form-control">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small">City *</label>
                                            <input type="text" name="shipping_city" class="form-control" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small">State *</label>
                                            <input type="text" name="shipping_state" class="form-control" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small">ZIP Code *</label>
                                            <input type="text" name="shipping_zip" class="form-control" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small">Country *</label>
                                            <select name="shipping_country" class="form-select" required>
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
                                @php
                                    $shippingMethods = [
                                        ['id' => 'free', 'name' => 'Free Shipping', 'description' => '5-7 business days', 'price' => 0],
                                        ['id' => 'standard', 'name' => 'Standard Shipping', 'description' => '3-5 business days', 'price' => 5.99],
                                        ['id' => 'express', 'name' => 'Express Shipping', 'description' => '1-2 business days', 'price' => 14.99],
                                        ['id' => 'overnight', 'name' => 'Overnight Shipping', 'description' => 'Next day delivery', 'price' => 24.99],
                                    ];
                                @endphp
                                @foreach($shippingMethods as $method)
                                    <div class="form-check mb-2">
                                        <input class="form-check-input shipping-method" type="radio" name="shipping_method" value="{{ $method['id'] }}"
                                            id="shipping_{{ $method['id'] }}" {{ $loop->first ? 'checked' : '' }}
                                            data-price="{{ $method['price'] }}">
                                        <label class="form-check-label d-flex justify-content-between" for="shipping_{{ $method['id'] }}">
                                            <span>
                                                <strong>{{ $method['name'] }}</strong><br>
                                                <small class="text-muted">{{ $method['description'] }}</small>
                                            </span>
                                            <span class="fw-semibold">
                                                @if($method['price'] > 0)
                                                    {{ number_format($method['price'], 2) }} {{ config('settings.currency', 'USD') }}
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
                                            id="payment_{{ $method['id'] }}" {{ $loop->first ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="payment_{{ $method['id'] }}">
                                            <i class="{{ $method['icon'] }} me-2"></i>{{ $method['name'] }}
                                        </label>
                                    </div>
                                @endforeach

                                <div id="stripeCardDetails" class="mt-3 p-3 bg-light rounded">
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
                            <input class="form-check-input" type="checkbox" name="terms" id="termsCheck" required>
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
                                @php $cartItems = Cart::instance('default')->content(); @endphp
                                @foreach($cartItems as $item)
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <img src="{{ asset($item->product->featured_image ?? 'images/placeholder.png') }}" class="rounded" style="width:40px;height:40px;object-fit:cover;">
                                        <div class="flex-grow-1 small">
                                            <span class="d-block">{{ $item->name }}</span>
                                            <span class="text-muted">Qty: {{ $item->qty }}</span>
                                        </div>
                                        <span class="fw-semibold small">{{ number_format($item->price * $item->qty, 2) }} {{ config('settings.currency', 'USD') }}</span>
                                    </div>
                                @endforeach

                                <hr>
                                <table class="table table-borderless mb-0 small">
                                    <tr>
                                        <td class="ps-0">Subtotal</td>
                                        <td class="text-end pe-0">{{ number_format(Cart::instance('default')->subtotal(), 2) }} {{ config('settings.currency', 'USD') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="ps-0">Shipping</td>
                                        <td class="text-end pe-0 shipping-display">Calculated at checkout</td>
                                    </tr>
                                    <tr>
                                        <td class="ps-0">Tax</td>
                                        <td class="text-end pe-0">{{ number_format(Cart::instance('default')->tax(), 2) }} {{ config('settings.currency', 'USD') }}</td>
                                    </tr>
                                    <tr class="border-top">
                                        <td class="ps-0 fw-bold">Total</td>
                                        <td class="text-end pe-0 fw-bold text-primary fs-5" id="orderTotal">
                                            {{ number_format(Cart::instance('default')->total(), 2) }} {{ config('settings.currency', 'USD') }}
                                        </td>
                                    </tr>
                                </table>

                                <div class="mt-3">
                                    <div class="input-group input-group-sm mb-2">
                                        <input type="text" name="coupon_code" class="form-control" placeholder="Coupon code">
                                        <button type="button" class="btn btn-outline-primary apply-coupon-checkout">Apply</button>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 btn-lg mt-3" id="placeOrderBtn">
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

@section('scripts')
    <script>
        document.querySelectorAll('.shipping-method').forEach(method => {
            method.addEventListener('change', function() {
                let price = parseFloat(this.dataset.price);
                let shippingDisplay = document.querySelector('.shipping-display');
                let orderTotal = document.getElementById('orderTotal');
                let baseTotal = {{ Cart::instance('default')->total() }};

                if (price > 0) {
                    shippingDisplay.textContent = price.toFixed(2) + ' {{ config('settings.currency', 'USD') }}';
                    orderTotal.textContent = (baseTotal + price).toFixed(2) + ' {{ config('settings.currency', 'USD') }}';
                } else {
                    shippingDisplay.textContent = 'Free';
                    orderTotal.textContent = baseTotal.toFixed(2) + ' {{ config('settings.currency', 'USD') }}';
                }
            });
        });

        document.querySelectorAll('input[name="payment_method"]').forEach(method => {
            method.addEventListener('change', function() {
                document.getElementById('stripeCardDetails').style.display =
                    this.value === 'stripe' ? 'block' : 'none';
            });
        });
    </script>
@endsection
