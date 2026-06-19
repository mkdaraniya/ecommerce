@extends('emails.layouts.email')

@section('content')
<p>Hello <strong>{{ $vendor->shop_name }}</strong>,</p>

<p>Congratulations! Your vendor account has been approved. You can now start selling your products on {{ config('app.name') }}.</p>

<p><strong>What's next?</strong></p>
<ul>
    <li>Set up your store profile</li>
    <li>Add your bank details for payouts</li>
    <li>Start adding products</li>
    <li>Configure shipping options</li>
</ul>

<div style="text-align: center; margin: 30px 0;">
    <a href="{{ route('vendor.dashboard') }}" class="button">Go to Dashboard</a>
</div>

<p>Best regards,<br>{{ config('app.name') }} Team</p>
@endsection
