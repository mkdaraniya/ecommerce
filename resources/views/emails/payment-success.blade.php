@extends('emails.layouts.email')

@section('content')
<p>Hello <strong>{{ $order->user->name }}</strong>,</p>

<p>We have successfully received your payment of <strong>{{ number_format($payment->amount, 2) }}</strong> for order <strong>#{{ $order->order_number }}</strong>.</p>

<p><strong>Payment Details:</strong></p>
<ul>
    <li>Transaction ID: {{ $payment->transaction_id }}</li>
    <li>Amount: {{ number_format($payment->amount, 2) }}</li>
    <li>Date: {{ $payment->paid_at ? $payment->paid_at->format('d M Y H:i') : now()->format('d M Y H:i') }}</li>
</ul>

<div style="text-align: center; margin: 30px 0;">
    <a href="{{ route('customer.orders.show', $order->id) }}" class="button">View Order</a>
</div>

<p>Best regards,<br>{{ config('app.name') }} Team</p>
@endsection
