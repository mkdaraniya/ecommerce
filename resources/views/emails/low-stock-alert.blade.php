@extends('emails.layouts.email')

@section('content')
<p>Hello <strong>{{ $product->vendor->shop_name ?? 'Vendor' }}</strong>,</p>

<p>This is an automated alert regarding low stock levels for the following product:</p>

<p><strong>Product:</strong> {{ $product->name }}</p>
<p><strong>SKU:</strong> {{ $product->sku }}</p>
<p><strong>Current Stock:</strong> <span class="text-danger">{{ $currentStock }}</span></p>
<p><strong>Low Stock Threshold:</strong> {{ $product->low_stock_threshold ?? 5 }}</p>

<p>Please restock this product as soon as possible to avoid stockouts.</p>

<div style="text-align: center; margin: 30px 0;">
    <a href="{{ route('vendor.products.edit', $product->id) }}" class="button">Manage Product</a>
</div>

<p>Best regards,<br>{{ config('app.name') }} Team</p>
@endsection
