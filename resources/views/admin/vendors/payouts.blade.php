@extends('layouts.admin')

@section('title', 'Vendor Payouts')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center">
    <div>
        <h4 class="fw-bold mb-0">Vendor Payouts</h4>
        <small class="text-muted">Manage vendor payouts</small>
    </div>
    <a href="{{ route('admin.vendor-payouts.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>New Payout
    </a>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin mb-0">
                <thead>
                    <tr>
                        <th>Vendor</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payouts ?? [] as $payout)
                        <tr>
                            <td class="fw-semibold">{{ $payout->vendor->store_name ?? 'N/A' }}</td>
                            <td class="fw-semibold">{{ number_format($payout->amount, 2) }}</td>
                            <td><small>{{ ucfirst($payout->payment_method ?? 'N/A') }}</small></td>
                            <td>
                                <span class="badge bg-{{ $payout->status === 'completed' ? 'success' : ($payout->status === 'pending' ? 'warning' : 'danger') }} badge-status">
                                    {{ ucfirst($payout->status) }}
                                </span>
                            </td>
                            <td><small>{{ $payout->created_at->format('M d, Y') }}</small></td>
                            <td>
                                @if($payout->status === 'pending')
                                    <form action="{{ route('admin.vendor-payouts.process', $payout->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success" title="Process"><i class="bi bi-check-lg"></i></button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">No payouts found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $payouts->links() ?? '' }}</div>
    </div>
</div>
@endsection
