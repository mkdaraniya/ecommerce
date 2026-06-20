@extends('layouts.vendor')

@section('title', 'Payouts')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">Payouts</h4>
    <small class="text-muted">View your earnings and payout history</small>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card-vendor bg-success text-white p-3">
            <h6 class="fw-semibold">Available Balance</h6>
            <h3 class="fw-bold mb-0">{{ number_format($balance ?? 0, 2) }}</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card-vendor bg-warning text-white p-3">
            <h6 class="fw-semibold">Pending Clearance</h6>
            <h3 class="fw-bold mb-0">{{ number_format($pendingAmount ?? 0, 2) }}</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card-vendor bg-info text-white p-3">
            <h6 class="fw-semibold">Total Paid</h6>
            <h3 class="fw-bold mb-0">{{ number_format($payouts->sum('amount') ?? 0, 2) }}</h3>
        </div>
    </div>
</div>

<div class="card card-vendor">
    <div class="card-header bg-white"><h6 class="mb-0 fw-bold">Payout History</h6></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payouts ?? [] as $payout)
                        <tr>
                            <td><small>{{ $payout->created_at->format('M d, Y') }}</small></td>
                            <td class="fw-semibold">{{ number_format($payout->amount, 2) }}</td>
                            <td><small>{{ ucfirst($payout->payment_method ?? 'N/A') }}</small></td>
                            <td>
                                <span class="badge bg-{{ $payout->status === 'completed' ? 'success' : ($payout->status === 'pending' ? 'warning' : 'danger') }} badge-status">
                                    {{ ucfirst($payout->status) }}
                                </span>
                            </td>
                            <td><small>{{ $payout->notes ?? '-' }}</small></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">No payouts yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $payouts->links() ?? '' }}</div>
    </div>
</div>
@endsection
