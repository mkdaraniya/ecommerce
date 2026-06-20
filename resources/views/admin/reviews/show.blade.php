@extends('layouts.admin')

@section('title', 'Review Details')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">Review Details</h4>
    <small class="text-muted">View customer review</small>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="fw-semibold text-muted small">Product</label>
                <p class="mb-0">{{ $review->product->name ?? 'N/A' }}</p>
            </div>
            <div class="col-md-6">
                <label class="fw-semibold text-muted small">Customer</label>
                <p class="mb-0">{{ $review->user->name ?? 'N/A' }} ({{ $review->user->email ?? '' }})</p>
            </div>
            <div class="col-md-6">
                <label class="fw-semibold text-muted small">Rating</label>
                <p class="mb-0">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }} text-warning"></i>
                    @endfor
                </p>
            </div>
            <div class="col-md-6">
                <label class="fw-semibold text-muted small">Status</label>
                <p class="mb-0">
                    <span class="badge bg-{{ $review->is_approved ? 'success' : 'warning' }} badge-status">
                        {{ $review->is_approved ? 'Approved' : 'Pending' }}
                    </span>
                </p>
            </div>
            <div class="col-12">
                <label class="fw-semibold text-muted small">Review</label>
                <p class="mb-0">{{ $review->comment }}</p>
            </div>
            <div class="col-12">
                <label class="fw-semibold text-muted small">Submitted</label>
                <p class="mb-0">{{ $review->created_at->format('M d, Y h:i A') }}</p>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            @if(!$review->is_approved)
                <form action="{{ route('admin.reviews.approve', $review->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success"><i class="bi bi-check-lg me-1"></i>Approve</button>
                </form>
            @endif
            <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary">Back to Reviews</a>
        </div>
    </div>
</div>
@endsection
