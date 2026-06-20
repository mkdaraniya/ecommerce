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
                        @php $sortBy = request('sort_by', 'created_at'); $sortOrder = request('sort_order', 'desc'); @endphp
                        <th>Order</th>
                        <th>Customer</th>
                        <th><a href="{{ route('admin.payments.index', array_merge(request()->query(), ['sort_by' => 'amount', 'sort_order' => $sortBy === 'amount' && $sortOrder === 'asc' ? 'desc' : 'asc'])) }}" class="text-decoration-none text-dark">Amount {!! $sortBy === 'amount' ? ($sortOrder === 'asc' ? '▲' : '▼') : '' !!}</a></th>
                        <th><a href="{{ route('admin.payments.index', array_merge(request()->query(), ['sort_by' => 'payment_method', 'sort_order' => $sortBy === 'payment_method' && $sortOrder === 'asc' ? 'desc' : 'asc'])) }}" class="text-decoration-none text-dark">Method {!! $sortBy === 'payment_method' ? ($sortOrder === 'asc' ? '▲' : '▼') : '' !!}</a></th>
                        <th><a href="{{ route('admin.payments.index', array_merge(request()->query(), ['sort_by' => 'status', 'sort_order' => $sortBy === 'status' && $sortOrder === 'asc' ? 'desc' : 'asc'])) }}" class="text-decoration-none text-dark">Status {!! $sortBy === 'status' ? ($sortOrder === 'asc' ? '▲' : '▼') : '' !!}</a></th>
                        <th><a href="{{ route('admin.payments.index', array_merge(request()->query(), ['sort_by' => 'created_at', 'sort_order' => $sortBy === 'created_at' && $sortOrder === 'asc' ? 'desc' : 'asc'])) }}" class="text-decoration-none text-dark">Date {!! $sortBy === 'created_at' ? ($sortOrder === 'asc' ? '▲' : '▼') : '' !!}</a></th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments ?? [] as $payment)
                        <tr>
                            <td><small class="text-muted">{{ $payment->gateway_transaction_id ?? '—' }}</small></td>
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
        <div class="mt-3">{{ $payments->appends(request()->query())->links() ?? '' }}</div>
    </div>
</div>
@endsection
