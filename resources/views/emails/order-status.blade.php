@extends('emails.layouts.email')

@section('content')
<p>Hello <strong>{{ $order->user->name }}</strong>,</p>

<p>The status of your order <strong>#{{ $order->order_number }}</strong> has been updated.</p>

<p><strong>New Status:</strong> {{ ucfirst($status) }}</p>

@if($reason)
<p><strong>Reason:</strong> {{ $reason }}</p>
@endif

<div style="text-align: center; margin: 30px 0;">
    <a href="{{ route('customer.orders.show', $order->id) }}" class="button">Track Order</a>
</div>

<p>Best regards,<br>{{ config('app.name') }} Team</p>
@endsection
