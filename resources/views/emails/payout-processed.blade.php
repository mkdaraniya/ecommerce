@extends('emails.layouts.email')

@section('content')
<p>Hello <strong>{{ $payout->vendor->shop_name }}</strong>,</p>

<p>Your payout has been processed successfully.</p>

<p><strong>Payout Details:</strong></p>
<ul>
    <li>Amount: {{ number_format($payout->amount, 2) }}</li>
    <li>Fee: {{ number_format($payout->fee, 2) }}</li>
    <li>Total: {{ number_format($payout->total, 2) }}</li>
    <li>Method: {{ ucfirst($payout->method) }}</li>
    <li>Reference: {{ $payout->reference ?? 'N/A' }}</li>
</ul>

<p>Best regards,<br>{{ config('app.name') }} Team</p>
@endsection
