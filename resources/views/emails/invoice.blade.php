@extends('emails.layouts.email')

@section('content')
<p>Hello <strong>{{ $order->user->name }}</strong>,</p>

<p>Please find your invoice attached below.</p>

<p><strong>Invoice #{{ $order->invoice_number ?? $order->order_number }}</strong></p>

<table>
    <thead>
        <tr>
            <th>Product</th>
            <th>Quantity</th>
            <th class="text-right">Price</th>
            <th class="text-right">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($items as $item)
        <tr>
            <td>{{ $item->name }}</td>
            <td>{{ $item->quantity }}</td>
            <td class="text-right">{{ number_format($item->unit_price, 2) }}</td>
            <td class="text-right">{{ number_format($item->total, 2) }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3" class="text-right"><strong>Subtotal</strong></td>
            <td class="text-right">{{ number_format($order->subtotal, 2) }}</td>
        </tr>
        <tr>
            <td colspan="3" class="text-right"><strong>Total</strong></td>
            <td class="text-right"><strong>{{ number_format($order->total, 2) }}</strong></td>
        </tr>
    </tfoot>
</table>

<p>Best regards,<br>{{ config('app.name') }} Team</p>
@endsection
