@extends('emails.layouts.email')

@section('content')
<p>Hello <strong>{{ $vendor->shop_name }}</strong>,</p>

<p>After reviewing your application, we regret to inform you that your vendor account could not be approved at this time.</p>

@if($reason)
<p><strong>Reason:</strong> {{ $reason }}</p>
@endif

<p>You are welcome to update your information and reapply. If you have any questions, please contact our support team.</p>

<p>Best regards,<br>{{ config('app.name') }} Team</p>
@endsection
