@extends('layouts.vendor')

@section('title', 'Order #' . $order->id)

@section('content')
<div class="content-header d-flex justify-content-between align-items-center">
    <div>
        <h4 class="fw-bold mb-0">Order #{{ $order->id }}</h4>
        <small class="text-muted">Order details</small>
    </div>
    <span class="badge bg-{{ $order->status === 'delivered' ? 'success' : ($order->status === 'pending' ? 'warning' : ($order->status === 'cancelled' ? 'danger' : 'info')) }} badge-status fs-6">
        {{ ucfirst($order->status) }}
    </span>
</div>

<div class="row g-3">
    <div class="col-md-8">
        <div class="card card-vendor">
            <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Order Items</h6></div>
            <div class="card-body p-0">
                <table class="table table-admin mb-0">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items ?? [] as $item)
                            <tr>
                                <td class="fw-semibold">{{ $item->product->name ?? 'N/A' }}</td>
                                <td>{{ number_format($item->price, 2) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td class="fw-semibold">{{ number_format($item->price * $item->quantity, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card card-vendor mt-3">
            <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Order Timeline</h6></div>
            <div class="card-body">
                @forelse($order->statuses ?? [] as $history)
                    <div class="d-flex gap-3 mb-3">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:32px;height:32px;">
                            <i class="bi bi-check" style="font-size:14px;"></i>
                        </div>
                        <div>
                            <p class="mb-0 fw-semibold">{{ ucfirst($history->status) }}</p>
                            <small class="text-muted">{{ $history->created_at?->format('M d, Y h:i A') ?: 'N/A' }}</small>
                        </div>
                    </div>
                @empty
                    <p class="text-muted mb-0">No status history</p>
                @endforelse
                <div class="d-flex gap-3">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 border" style="width:32px;height:32px;">
                        <i class="bi bi-plus"></i>
                    </div>
                    <div>
                        <p class="mb-0 fw-semibold">Order Placed</p>
                        <small class="text-muted">{{ $order->created_at->format('M d, Y h:i A') }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-vendor">
            <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Order Summary</h6></div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal</span>
                    <span>{{ number_format($order->subtotal, 2) }}</span>
                </div>
                @if($order->discount > 0)
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Discount</span>
                        <span class="text-danger">-{{ number_format($order->discount, 2) }}</span>
                    </div>
                @endif
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Shipping</span>
                    <span>{{ number_format($order->shipping_cost, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Tax</span>
                    <span>{{ number_format($order->tax, 2) }}</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between fw-bold">
                    <span>Total</span>
                    <span>{{ number_format($order->total, 2) }}</span>
                </div>
            </div>
        </div>

        <div class="card card-vendor mt-3">
            <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Customer</h6></div>
            <div class="card-body">
                <p class="mb-1 fw-semibold">{{ $order->shipping_name ?: ($order->user->name ?? 'N/A') }}</p>
                <small class="d-block text-muted">{{ $order->shipping_address_line1 ?? '' }}</small>
                @if($order->shipping_address_line2)<small class="d-block text-muted">{{ $order->shipping_address_line2 }}</small>@endif
                <small class="d-block text-muted">{{ $order->shipping_city ?? '' }}, {{ $order->shipping_state ?? '' }} {{ $order->shipping_zip ?? '' }}</small>
                <small class="d-block text-muted">{{ $order->shipping_phone ?? '' }}</small>
            </div>
        </div>

        @if(isset($allowedTransitions) && count($allowedTransitions))
            <div class="card card-vendor mt-3">
                <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Update Status</h6></div>
                <div class="card-body">
                    @foreach($allowedTransitions as $transition)
                        <form action="{{ route('vendor.orders.status', $order->id) }}" method="POST" class="mb-2">
                            @csrf
                            <input type="hidden" name="status" value="{{ $transition }}">
                            <button type="submit" class="btn btn-outline-primary btn-sm w-100">
                                Mark as {{ ucfirst($transition) }}
                            </button>
                        </form>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
