@extends('layouts.vendor')

@section('title', 'Payout Details')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">Payout Details</h4>
    <small class="text-muted">Payout information</small>
</div>

<div class="card card-vendor">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="fw-semibold text-muted small">Amount</label>
                <p class="mb-0 fw-bold fs-5">{{ number_format($payout->amount, 2) }}</p>
            </div>
            <div class="col-md-4">
                <label class="fw-semibold text-muted small">Status</label>
                <p class="mb-0">
                    <span class="badge bg-{{ $payout->status === 'completed' ? 'success' : ($payout->status === 'pending' ? 'warning' : 'danger') }} badge-status">
                        {{ ucfirst($payout->status) }}
                    </span>
                </p>
            </div>
            <div class="col-md-4">
                <label class="fw-semibold text-muted small">Date</label>
                <p class="mb-0">{{ $payout->created_at->format('M d, Y h:i A') }}</p>
            </div>
            <div class="col-md-6">
                <label class="fw-semibold text-muted small">Payment Method</label>
                <p class="mb-0">{{ ucfirst($payout->payment_method ?? 'N/A') }}</p>
            </div>
            <div class="col-md-6">
                <label class="fw-semibold text-muted small">Reference</label>
                <p class="mb-0">{{ $payout->reference ?? 'N/A' }}</p>
            </div>
            @if($payout->notes)
                <div class="col-12">
                    <label class="fw-semibold text-muted small">Notes</label>
                    <p class="mb-0">{{ $payout->notes }}</p>
                </div>
            @endif
        </div>
        <div class="mt-4">
            <a href="{{ route('vendor.payouts.index') }}" class="btn btn-outline-secondary">Back to Payouts</a>
        </div>
    </div>
</div>
@endsection
