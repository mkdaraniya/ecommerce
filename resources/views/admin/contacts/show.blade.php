@extends('layouts.admin')

@section('title', 'Contact Message')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">Contact Message</h4>
    <small class="text-muted">View customer inquiry details</small>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="fw-semibold text-muted small">Name</label>
                <p class="mb-0">{{ $message->name }}</p>
            </div>
            <div class="col-md-4">
                <label class="fw-semibold text-muted small">Email</label>
                <p class="mb-0">{{ $message->email }}</p>
            </div>
            <div class="col-md-4">
                <label class="fw-semibold text-muted small">Phone</label>
                <p class="mb-0">{{ $message->phone ?? 'N/A' }}</p>
            </div>
            <div class="col-12">
                <label class="fw-semibold text-muted small">Subject</label>
                <p class="mb-0">{{ $message->subject ?? 'No subject' }}</p>
            </div>
            <div class="col-12">
                <label class="fw-semibold text-muted small">Message</label>
                <p class="mb-0">{{ $message->message }}</p>
            </div>
            <div class="col-12">
                <label class="fw-semibold text-muted small">Received</label>
                <p class="mb-0">{{ $message->created_at->format('M d, Y h:i A') }}</p>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <a href="mailto:{{ $message->email }}" class="btn btn-primary"><i class="bi bi-reply me-1"></i>Reply via Email</a>
            <a href="{{ route('admin.contacts.index') }}" class="btn btn-outline-secondary">Back</a>
        </div>
    </div>
</div>
@endsection
