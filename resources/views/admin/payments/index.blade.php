@extends('layouts.admin')

@section('title', 'Manage Payments')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">Payments</h4>
    <small class="text-muted">View payment transactions</small>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin mb-0">
                <thead>
                    <tr>
                        <th>Transaction ID</th>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments ?? [] as $payment)
                        <tr>
                            <td><small class="text-muted">{{ $payment->transaction_id ?? 'N/A' }}</small></td>
                            <td><a href="{{ route('admin.orders.show', $payment->order_id) }}" class="text-decoration-none">#{{ $payment->order_id }}</a></td>
                            <td><small>{{ $payment->order->user->name ?? 'N/A' }}</small></td>
                            <td class="fw-semibold">{{ number_format($payment->amount, 2) }}</td>
                            <td><span class="badge bg-info badge-status">{{ ucfirst($payment->payment_method ?? 'N/A') }}</span></td>
                            <td>
                                <span class="badge bg-{{ $payment->status === 'completed' ? 'success' : ($payment->status === 'pending' ? 'warning' : 'danger') }} badge-status">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </td>
                            <td><small>{{ $payment->created_at->format('M d, Y') }}</small></td>
                            <td>
                                <a href="{{ route('admin.payments.show', $payment->id) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-4 text-muted">No payments found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $payments->links() ?? '' }}</div>
    </div>
</div>
@endsection
