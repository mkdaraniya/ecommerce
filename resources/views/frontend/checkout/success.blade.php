@extends('layouts.frontend')

@section('title', 'Order Confirmed - '.config('app.name'))

@section('content')
    @include('frontend.partials.breadcrumb', ['items' => [
        ['label' => 'Cart', 'url' => route('cart.index')],
        ['label' => 'Checkout', 'url' => route('checkout.index')],
        ['label' => 'Success']
    ]])

    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <div class="display-1 text-success mb-3">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2 class="fw-bold">Order Placed Successfully!</h2>
                <p class="text-muted fs-5">Thank you for your purchase. Your order has been confirmed.</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body text-center p-5">
                            <h5 class="fw-bold">Order Number</h5>
                            <h2 class="text-primary fw-bold">#{{ $order->order_number ?? 'N/A' }}</h2>
                            <p class="text-muted mb-0">
                                Placed on {{ ($order->created_at ?? now())->format('F d, Y \a\t h:i A') }}
                            </p>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white">
                            <h6 class="mb-0 fw-bold">Order Summary</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-borderless mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Product</th>
                                            <th class="text-end">Price</th>
                                            <th class="text-center">Qty</th>
                                            <th class="text-end">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($order->items ?? [] as $item)
                                            <tr>
                                                <td>
                                                    <span class="fw-semibold">{{ $item->product->name ?? $item->name }}</span>
                                                    @if($item->variant_attributes)
                                                        <small class="text-muted d-block">
                                                            @foreach($item->variant_attributes as $attrName => $attrValue)
                                                                <span class="me-2">{{ $attrName }}: <strong>{{ $attrValue }}</strong></span>
                                                            @endforeach
                                                        </small>
                                                    @endif
                                                </td>
                                                <td class="text-end">{{ number_format($item->price, 2) }} {{ config('settings.currency', 'USD') }}</td>
                                                <td class="text-center">{{ $item->quantity }}</td>
                                                <td class="text-end fw-semibold">{{ number_format($item->price * $item->quantity, 2) }} {{ config('settings.currency', 'USD') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="border-top">
                                        <tr>
                                            <td colspan="3" class="text-end fw-semibold">Subtotal</td>
                                            <td class="text-end">{{ number_format($order->subtotal ?? 0, 2) }} {{ config('settings.currency', 'USD') }}</td>
                                        </tr>
                                        @if($order->discount > 0)
                                            <tr>
                                                <td colspan="3" class="text-end fw-semibold text-success">Discount</td>
                                                <td class="text-end text-success">-{{ number_format($order->discount, 2) }} {{ config('settings.currency', 'USD') }}</td>
                                            </tr>
                                        @endif
                                        <tr>
                                            <td colspan="3" class="text-end fw-semibold">Shipping</td>
                                            <td class="text-end">{{ number_format($order->shipping_cost ?? 0, 2) }} {{ config('settings.currency', 'USD') }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="text-end fw-semibold">Tax</td>
                                            <td class="text-end">{{ number_format($order->tax ?? 0, 2) }} {{ config('settings.currency', 'USD') }}</td>
                                        </tr>
                                        <tr class="border-top">
                                            <td colspan="3" class="text-end fw-bold fs-5">Total</td>
                                            <td class="text-end fw-bold fs-5 text-primary">{{ number_format($order->total ?? 0, 2) }} {{ config('settings.currency', 'USD') }}</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white">
                            <h6 class="mb-0 fw-bold">Shipping Address</h6>
                        </div>
                        <div class="card-body">
                            <p class="mb-1"><strong>{{ $order->shipping_first_name ?? '' }} {{ $order->shipping_last_name ?? '' }}</strong></p>
                            <p class="mb-1">{{ $order->shipping_address_line1 ?? '' }}</p>
                            @if($order->shipping_address_line2)
                                <p class="mb-1">{{ $order->shipping_address_line2 }}</p>
                            @endif
                            <p class="mb-1">{{ $order->shipping_city ?? '' }}, {{ $order->shipping_state ?? '' }} {{ $order->shipping_zip ?? '' }}</p>
                            <p class="mb-0">{{ $order->shipping_country ?? '' }}</p>
                        </div>
                    </div>

                    <div class="text-center">
                        <p class="text-muted mb-3">
                            A confirmation email has been sent to <strong>{{ $order->shipping_email ?? auth()->user()->email ?? 'your email' }}</strong>
                        </p>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="{{ route('customer.orders.show', $order->id) }}" class="btn btn-primary btn-lg px-4">
                                <i class="fas fa-eye me-2"></i>View Order
                            </a>
                            <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-lg px-4">
                                <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
