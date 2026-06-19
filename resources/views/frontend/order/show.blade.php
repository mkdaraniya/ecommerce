@extends('layouts.frontend')

@section('title', 'Order #'.$order->order_number.' - '.config('app.name'))

@section('content')
    @include('frontend.partials.breadcrumb', ['items' => [
        ['label' => 'My Orders', 'url' => route('frontend.order.index')],
        ['label' => 'Order #'.$order->order_number]
    ]])

    <section class="py-4">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0">Order #{{ $order->order_number }}</h4>
                <div>
                    <a href="{{ route('order.invoice', $order->id) }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-download me-1"></i>Download Invoice
                    </a>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Order Status</h6>
                    <div class="status-timeline d-flex justify-content-between">
                        @php
                            $statuses = ['pending', 'processing', 'shipped', 'delivered'];
                            $currentStatus = array_search($order->status, $statuses);
                            $cancelled = $order->status === 'cancelled';
                        @endphp
                        @foreach($statuses as $index => $status)
                            <div class="text-center {{ $index <= $currentStatus && !$cancelled ? 'text-primary' : 'text-muted' }}" style="flex:1;">
                                <div class="status-dot mx-auto mb-2 rounded-circle {{ $index <= $currentStatus && !$cancelled ? 'bg-primary' : 'bg-secondary' }}" style="width:30px;height:30px;line-height:30px;">
                                    @if($index < $currentStatus)
                                        <i class="fas fa-check text-white"></i>
                                    @elseif($index == $currentStatus && !$cancelled)
                                        <i class="fas fa-circle text-white" style="font-size:10px;"></i>
                                    @else
                                        <i class="far fa-circle text-white-50"></i>
                                    @endif
                                </div>
                                <small class="d-block mt-1 text-uppercase fw-semibold">{{ $status }}</small>
                            </div>
                            @if(!$loop->last)
                                <div class="align-self-center flex-grow-1" style="height:2px;background:{{ $index < $currentStatus && !$cancelled ? '#0d6efd' : '#dee2e6' }};margin:0 -1px;"></div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white">
                            <h6 class="mb-0 fw-bold">Order Items</h6>
                        </div>
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th class="text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <img src="{{ asset($item->product->featured_image ?? 'images/placeholder.png') }}" class="rounded" style="width:50px;height:50px;object-fit:cover;">
                                                    <div>
                                                        <h6 class="mb-0 small">{{ $item->product->name ?? $item->name }}</h6>
                                                        @if($item->attributes)
                                                            <small class="text-muted">{{ $item->attributes }}</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ number_format($item->price, 2) }} {{ config('settings.currency', 'USD') }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td class="text-end fw-semibold">{{ number_format($item->price * $item->quantity, 2) }} {{ config('settings.currency', 'USD') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="border-top">
                                    <tr><td colspan="3" class="text-end">Subtotal</td><td class="text-end">{{ number_format($order->subtotal, 2) }} {{ config('settings.currency', 'USD') }}</td></tr>
                                    @if($order->discount > 0)
                                        <tr><td colspan="3" class="text-end text-success">Discount</td><td class="text-end text-success">-{{ number_format($order->discount, 2) }} {{ config('settings.currency', 'USD') }}</td></tr>
                                    @endif
                                    <tr><td colspan="3" class="text-end">Shipping</td><td class="text-end">{{ number_format($order->shipping_cost, 2) }} {{ config('settings.currency', 'USD') }}</td></tr>
                                    <tr><td colspan="3" class="text-end">Tax</td><td class="text-end">{{ number_format($order->tax, 2) }} {{ config('settings.currency', 'USD') }}</td></tr>
                                    <tr class="border-top"><td colspan="3" class="text-end fw-bold fs-5">Total</td><td class="text-end fw-bold fs-5 text-primary">{{ number_format($order->total, 2) }} {{ config('settings.currency', 'USD') }}</td></tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header bg-white">
                            <h6 class="mb-0 fw-bold"><i class="fas fa-info-circle me-2"></i>Order Info</h6>
                        </div>
                        <div class="card-body small">
                            <div class="mb-2">
                                <span class="text-muted d-block">Order Number</span>
                                <span class="fw-semibold">#{{ $order->order_number }}</span>
                            </div>
                            <div class="mb-2">
                                <span class="text-muted d-block">Date Placed</span>
                                <span>{{ $order->created_at->format('F d, Y \a\t h:i A') }}</span>
                            </div>
                            <div class="mb-2">
                                <span class="text-muted d-block">Payment Method</span>
                                <span>{{ ucfirst($order->payment_method) }}</span>
                            </div>
                            <div class="mb-2">
                                <span class="text-muted d-block">Payment Status</span>
                                <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : 'warning' }}">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header bg-white">
                            <h6 class="mb-0 fw-bold"><i class="fas fa-map-marker-alt me-2"></i>Shipping Address</h6>
                        </div>
                        <div class="card-body small">
                            <p class="mb-1 fw-semibold">{{ $order->shipping_first_name }} {{ $order->shipping_last_name }}</p>
                            <p class="mb-1">{{ $order->shipping_address_line1 }}</p>
                            @if($order->shipping_address_line2)<p class="mb-1">{{ $order->shipping_address_line2 }}</p>@endif
                            <p class="mb-1">{{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}</p>
                            <p class="mb-1">{{ $order->shipping_country }}</p>
                            <p class="mb-0"><i class="fas fa-envelope me-1"></i>{{ $order->shipping_email }}</p>
                            <p class="mb-0"><i class="fas fa-phone me-1"></i>{{ $order->shipping_phone }}</p>
                        </div>
                    </div>

                    @if($order->status === 'pending' || $order->status === 'processing')
                        <form action="{{ route('order.cancel', $order->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger w-100" onclick="return confirm('Are you sure you want to cancel this order?')">
                                <i class="fas fa-times me-2"></i>Cancel Order
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection

@section('styles')
    <style>
        .status-timeline .status-dot {
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
@endsection
