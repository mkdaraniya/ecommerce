@extends('emails.layouts.email')

@section('content')
<p>Hello <strong>{{ $user->name }}</strong>,</p>

<p>Thank you for creating an account with us! We're thrilled to have you on board.</p>

<p>With your new account, you can:</p>
<ul>
    <li>Browse and shop from multiple vendors</li>
    <li>Track your orders in real-time</li>
    <li>Save items to your wishlist</li>
    <li>Write reviews for products</li>
    <li>Access exclusive deals and offers</li>
</ul>

<div style="text-align: center; margin: 30px 0;">
    <a href="{{ url('/') }}" class="button">Start Shopping</a>
</div>

<p>If you have any questions, feel free to contact our support team.</p>

<p>Best regards,<br>{{ config('app.name') }} Team</p>
@endsection
