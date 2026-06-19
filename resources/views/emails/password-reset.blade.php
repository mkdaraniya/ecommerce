@extends('emails.layouts.email')

@section('content')
<p>Hello <strong>{{ $user->name }}</strong>,</p>

<p>You are receiving this email because we received a password reset request for your account.</p>

<div style="text-align: center; margin: 30px 0;">
    <a href="{{ url('/password/reset/' . $token . '?email=' . urlencode($user->email)) }}" class="button">Reset Password</a>
</div>

<p>This password reset link will expire in 60 minutes.</p>

<p>If you did not request a password reset, no further action is required.</p>

<p>Best regards,<br>{{ config('app.name') }} Team</p>
@endsection
