@extends('emails.layouts.email')

@section('content')
<p>Hello <strong>{{ $order->user->name }}</strong>,</p>

<p>Thank you for your order! Your order has been confirmed and is being processed.</p>

<p><strong>Order #{{ $order->order_number }}</strong></p>

<table>
    <thead>
        <tr>
            <th>Product</th>
            <th>Quantity</th>
            <th class="text-right">Price</th>
        </tr>
    </thead>
    <tbody>
        @foreach($items as $item)
        <tr>
            <td>{{ $item->name }}</td>
            <td>{{ $item->quantity }}</td>
            <td class="text-right">{{ number_format($item->total, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="2" class="text-right"><strong>Subtotal</strong></td>
            <td class="text-right">{{ number_format($order->subtotal, 2) }}</td>
        </tr>
        @if($order->discount > 0)
        <tr>
            <td colspan="2" class="text-right"><strong>Discount</strong></td>
            <td class="text-right">-{{ number_format($order->discount, 2) }}</td>
        </tr>
        @endif
        <tr>
            <td colspan="2" class="text-right"><strong>Shipping</strong></td>
            <td class="text-right">{{ number_format($order->shipping_cost, 2) }}</td>
        </tr>
        <tr>
            <td colspan="2" class="text-right"><strong>Tax</strong></td>
            <td class="text-right">{{ number_format($order->tax, 2) }}</td>
        </tr>
        <tr>
            <td colspan="2" class="text-right"><strong>Total</strong></td>
            <td class="text-right"><strong>{{ number_format($order->total, 2) }}</strong></td>
        </tr>
    </tfoot>
</table>

<div style="text-align: center; margin: 30px 0;">
    <a href="{{ route('customer.orders.show', $order->id) }}" class="button">View Order</a>
</div>

<p>Best regards,<br>{{ config('app.name') }} Team</p>
@endsection
