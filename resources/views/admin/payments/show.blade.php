@extends('layouts.admin')

@section('title', 'Payment Details')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">Payment Details</h4>
    <small class="text-muted">Transaction information</small>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="fw-semibold text-muted small">Transaction ID</label>
                <p class="mb-0">{{ $payment->transaction_id ?? 'N/A' }}</p>
            </div>
            <div class="col-md-4">
                <label class="fw-semibold text-muted small">Order</label>
                <p class="mb-0"><a href="{{ route('admin.orders.show', $payment->order_id) }}">#{{ $payment->order_id }}</a></p>
            </div>
            <div class="col-md-4">
                <label class="fw-semibold text-muted small">Amount</label>
                <p class="mb-0 fw-bold">{{ number_format($payment->amount, 2) }}</p>
            </div>
            <div class="col-md-4">
                <label class="fw-semibold text-muted small">Payment Method</label>
                <p class="mb-0">{{ ucfirst($payment->payment_method ?? 'N/A') }}</p>
            </div>
            <div class="col-md-4">
                <label class="fw-semibold text-muted small">Status</label>
                <p class="mb-0">
                    <span class="badge bg-{{ $payment->status === 'completed' ? 'success' : ($payment->status === 'pending' ? 'warning' : 'danger') }} badge-status">
                        {{ ucfirst($payment->status) }}
                    </span>
                </p>
            </div>
            <div class="col-md-4">
                <label class="fw-semibold text-muted small">Date</label>
                <p class="mb-0">{{ $payment->created_at->format('M d, Y h:i A') }}</p>
            </div>
            @if($payment->notes)
                <div class="col-12">
                    <label class="fw-semibold text-muted small">Notes</label>
                    <p class="mb-0">{{ $payment->notes }}</p>
                </div>
            @endif
        </div>
        <div class="mt-4">
            <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary">Back to Payments</a>
        </div>
    </div>
</div>
@endsection
