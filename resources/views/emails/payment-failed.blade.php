@extends('emails.layouts.email')

@section('content')
<p>Hello <strong>{{ $order->user->name }}</strong>,</p>

<p>Unfortunately, the payment for your order <strong>#{{ $order->order_number }}</strong> has failed.</p>

@if($error)
<p><strong>Error:</strong> {{ $error }}</p>
@endif

<p>Please try again or use a different payment method to complete your order.</p>

<div style="text-align: center; margin: 30px 0;">
    <a href="{{ route('checkout.index') }}" class="button">Try Again</a>
</div>

<p>Best regards,<br>{{ config('app.name') }} Team</p>
@endsection
