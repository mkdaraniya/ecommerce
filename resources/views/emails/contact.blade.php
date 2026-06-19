@extends('emails.layouts.email')

@section('content')
<p>You have received a new contact message.</p>

<p><strong>Details:</strong></p>
<ul>
    <li>Name: {{ $data['name'] ?? 'N/A' }}</li>
    <li>Email: {{ $data['email'] ?? 'N/A' }}</li>
    @if(!empty($data['phone']))
    <li>Phone: {{ $data['phone'] }}</li>
    @endif
    <li>Subject: {{ $data['subject'] ?? 'N/A' }}</li>
</ul>

<p><strong>Message:</strong></p>
<p>{{ $data['message'] ?? 'N/A' }}</p>

<p>Best regards,<br>{{ config('app.name') }} Team</p>
@endsection
