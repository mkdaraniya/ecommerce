@extends('layouts.admin')

@section('title', 'Order #'.$order->order_number)

@section('content')
    <div class="content-header d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-0">Order #{{ $order->order_number }}</h4>
            <small class="text-muted">Placed on {{ $order->created_at->format('F d, Y \a\t h:i A') }}</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Back to Orders
            </a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card card-dashboard mb-3">
                <div class="card-header bg-white">
                    <h6 class="mb-0 fw-bold">Order Items</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-admin mb-0">
                        <thead>
                            <tr><th>Product</th><th>Price</th><th>Qty</th><th class="text-end">Total</th></tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ asset($item->product->featured_image ?? 'images/placeholder.png') }}" class="rounded" style="width:40px;height:40px;object-fit:cover;">
                                            <div>
                                                <span class="fw-semibold small">{{ $item->product->name ?? $item->name }}</span>
                                                @if($item->attributes)
                                                    <br><small class="text-muted">{{ is_array($item->attributes) ? implode(', ', $item->attributes) : $item->attributes }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ number_format($item->price, 2) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td class="text-end fw-semibold">{{ number_format($item->price * $item->quantity, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr><td colspan="3" class="text-end">Subtotal</td><td class="text-end">{{ number_format($order->subtotal, 2) }}</td></tr>
                            @if($order->discount > 0)
                                <tr><td colspan="3" class="text-end text-success">Discount</td><td class="text-end text-success">-{{ number_format($order->discount, 2) }}</td></tr>
                            @endif
                            <tr><td colspan="3" class="text-end">Shipping</td><td class="text-end">{{ number_format($order->shipping_cost, 2) }}</td></tr>
                            <tr><td colspan="3" class="text-end">Tax</td><td class="text-end">{{ number_format($order->tax, 2) }}</td></tr>
                            <tr class="border-top"><td colspan="3" class="text-end fw-bold fs-5">Total</td><td class="text-end fw-bold fs-5 text-primary">{{ number_format($order->total, 2) }} {{ config('settings.currency', 'USD') }}</td></tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="card card-dashboard mb-3">
                <div class="card-header bg-white">
                    <h6 class="mb-0 fw-bold">Status History</h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @forelse($order->statusHistory ?? [] as $history)
                            <div class="d-flex gap-3 mb-3">
                                <div class="timeline-dot mt-1">
                                    <div class="rounded-circle bg-primary" style="width:12px;height:12px;"></div>
                                </div>
                                <div>
                                    <span class="fw-semibold">{{ ucfirst($history->status) }}</span>
                                    <span class="text-muted small ms-2">{{ $history->created_at->format('M d, Y h:i A') }}</span>
                                    @if($history->comment)
                                        <p class="mb-0 small text-muted">{{ $history->comment }}</p>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="d-flex gap-3 mb-3">
                                <div class="timeline-dot mt-1">
                                    <div class="rounded-circle bg-warning" style="width:12px;height:12px;"></div>
                                </div>
                                <div>
                                    <span class="fw-semibold">Pending</span>
                                    <span class="text-muted small ms-2">{{ $order->created_at->format('M d, Y h:i A') }}</span>
                                    <p class="mb-0 small text-muted">Order placed</p>
                                </div>
                            </div>
                            @if($order->status === 'processing' || $order->status === 'shipped' || $order->status === 'delivered')
                                <div class="d-flex gap-3 mb-3">
                                    <div class="timeline-dot mt-1"><div class="rounded-circle bg-info" style="width:12px;height:12px;"></div></div>
                                    <div><span class="fw-semibold">Processing</span></div>
                                </div>
                            @endif
                            @if($order->status === 'shipped' || $order->status === 'delivered')
                                <div class="d-flex gap-3 mb-3">
                                    <div class="timeline-dot mt-1"><div class="rounded-circle bg-primary" style="width:12px;height:12px;"></div></div>
                                    <div><span class="fw-semibold">Shipped</span></div>
                                </div>
                            @endif
                            @if($order->status === 'delivered')
                                <div class="d-flex gap-3 mb-3">
                                    <div class="timeline-dot mt-1"><div class="rounded-circle bg-success" style="width:12px;height:12px;"></div></div>
                                    <div><span class="fw-semibold">Delivered</span></div>
                                </div>
                            @endif
                            @if($order->status === 'cancelled')
                                <div class="d-flex gap-3 mb-3">
                                    <div class="timeline-dot mt-1"><div class="rounded-circle bg-danger" style="width:12px;height:12px;"></div></div>
                                    <div><span class="fw-semibold text-danger">Cancelled</span></div>
                                </div>
                            @endif
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-dashboard mb-3">
                <div class="card-header bg-white">
                    <h6 class="mb-0 fw-bold">Update Status</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST">
                        @csrf
                        <div class="mb-2">
                            <select name="status" class="form-select form-select-sm">
                                <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                                <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                <option value="refunded" {{ $order->status === 'refunded' ? 'selected' : '' }}>Refunded</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <textarea name="comment" class="form-control form-control-sm" rows="2" placeholder="Comment (optional)"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-100">
                            <i class="bi bi-arrow-up-circle me-1"></i>Update Status
                        </button>
                    </form>
                </div>
            </div>

            <div class="card card-dashboard mb-3">
                <div class="card-header bg-white">
                    <h6 class="mb-0 fw-bold">Customer Information</h6>
                </div>
                <div class="card-body small">
                    <p class="mb-1 fw-semibold">{{ $order->shipping_first_name }} {{ $order->shipping_last_name }}</p>
                    <p class="mb-1"><i class="bi bi-envelope me-1"></i>{{ $order->shipping_email }}</p>
                    <p class="mb-1"><i class="bi bi-telephone me-1"></i>{{ $order->shipping_phone }}</p>
                </div>
            </div>

            <div class="card card-dashboard mb-3">
                <div class="card-header bg-white">
                    <h6 class="mb-0 fw-bold">Shipping Address</h6>
                </div>
                <div class="card-body small">
                    <p class="mb-1">{{ $order->shipping_address_line1 }}</p>
                    @if($order->shipping_address_line2)<p class="mb-1">{{ $order->shipping_address_line2 }}</p>@endif
                    <p class="mb-1">{{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}</p>
                    <p class="mb-0">{{ $order->shipping_country }}</p>
                </div>
            </div>

            <div class="card card-dashboard mb-3">
                <div class="card-header bg-white">
                    <h6 class="mb-0 fw-bold">Payment Information</h6>
                </div>
                <div class="card-body small">
                    <table class="table table-borderless mb-0">
                        <tr><td class="ps-0">Method</td><td class="pe-0 text-end">{{ ucfirst($order->payment_method) }}</td></tr>
                        <tr><td class="ps-0">Status</td>
                            <td class="pe-0 text-end">
                                <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : 'warning' }}">{{ ucfirst($order->payment_status) }}</span>
                            </td>
                        </tr>
                        @if($order->transaction_id)
                            <tr><td class="ps-0">Transaction ID</td><td class="pe-0 text-end"><small>{{ $order->transaction_id }}</small></td></tr>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
