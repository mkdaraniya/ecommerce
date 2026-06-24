@extends('layouts.admin')

@section('title', 'Invoice #' . $order->id)

@section('content')
<div class="content-header d-flex justify-content-between align-items-center">
    <div>
        <h4 class="fw-bold mb-0">Invoice #{{ $order->id }}</h4>
        <small class="text-muted">Order invoice details</small>
    </div>
    <button onclick="window.print()" class="btn btn-primary btn-sm"><i class="bi bi-printer me-1"></i>Print</button>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-6">
                <h6 class="fw-bold">{{ config('app.name') }}</h6>
                <small class="text-muted d-block">Invoice Date: {{ $order->created_at->format('M d, Y') }}</small>
                <small class="text-muted d-block">Invoice #: INV-{{ $order->id }}</small>
            </div>
            <div class="col-6 text-end">
                <h6 class="fw-bold">Bill To:</h6>
                <small class="d-block">{{ $order->shipping_name ?: ($order->user->name ?? 'N/A') }}</small>
                <small class="d-block">{{ $order->shipping_address_line1 ?? '' }}</small>
                @if($order->shipping_address_line2)<small class="d-block">{{ $order->shipping_address_line2 }}</small>@endif
                <small class="d-block">{{ $order->shipping_city ?? '' }} {{ $order->shipping_state ?? '' }} {{ $order->shipping_zip ?? '' }}</small>
                <small class="d-block">{{ $order->shipping_phone ?? $order->user->phone ?? '' }}</small>
            </div>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>SKU</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Price</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items ?? [] as $item)
                    <tr>
                        <td>{{ $item->product->name ?? 'N/A' }}</td>
                        <td><small>{{ $item->product->sku ?? 'N/A' }}</small></td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-end">{{ number_format($item->price, 2) }}</td>
                        <td class="text-end">{{ number_format($item->price * $item->quantity, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" class="text-end fw-semibold">Subtotal</td>
                    <td class="text-end">{{ number_format($order->subtotal, 2) }}</td>
                </tr>
                @if($order->discount > 0)
                    <tr>
                        <td colspan="4" class="text-end fw-semibold">Discount</td>
                        <td class="text-end text-danger">-{{ number_format($order->discount, 2) }}</td>
                    </tr>
                @endif
                <tr>
                    <td colspan="4" class="text-end fw-semibold">Shipping</td>
                    <td class="text-end">{{ number_format($order->shipping_cost, 2) }}</td>
                </tr>
                <tr>
                    <td colspan="4" class="text-end fw-semibold">Tax</td>
                    <td class="text-end">{{ number_format($order->tax, 2) }}</td>
                </tr>
                <tr>
                    <td colspan="4" class="text-end fw-bold">Total</td>
                    <td class="text-end fw-bold">{{ number_format($order->total, 2) }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="mt-3">
            <small class="text-muted">Payment Method: {{ ucfirst($order->payment_method ?? 'N/A') }}</small><br>
            <small class="text-muted">Order Status: {{ ucfirst($order->status) }}</small>
        </div>
    </div>
</div>

<style media="print">
    .sidebar, .navbar-admin, .btn, footer, .content-header .btn { display: none !important; }
    .main-content { margin-left: 0 !important; }
    .card { box-shadow: none !important; border: 1px solid #dee2e6 !important; }
</style>
@endsection
