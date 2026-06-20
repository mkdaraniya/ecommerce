@extends('layouts.admin')

@section('title', 'Manage Coupons')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center">
    <div>
        <h4 class="fw-bold mb-0">Coupons</h4>
        <small class="text-muted">Manage discount coupons</small>
    </div>
    <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Add Coupon
    </a>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin mb-0">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Type</th>
                        <th>Value</th>
                        <th>Usage</th>
                        <th>Valid From</th>
                        <th>Valid To</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($coupons ?? [] as $coupon)
                        <tr>
                            <td class="fw-semibold">{{ $coupon->code }}</td>
                            <td><span class="badge bg-info badge-status">{{ ucfirst($coupon->type) }}</span></td>
                            <td>{{ $coupon->type === 'percentage' ? $coupon->value.'%' : number_format($coupon->value, 2) }}</td>
                            <td>{{ $coupon->used }} / {{ $coupon->max_use ?? '∞' }}</td>
                            <td><small>{{ $coupon->start_date ? $coupon->start_date->format('M d, Y') : '-' }}</small></td>
                            <td><small>{{ $coupon->end_date ? $coupon->end_date->format('M d, Y') : '-' }}</small></td>
                            <td>
                                @php $now = now(); @endphp
                                @if(!$coupon->is_active)
                                    <span class="badge bg-secondary badge-status">Inactive</span>
                                @elseif($coupon->start_date && $now < $coupon->start_date)
                                    <span class="badge bg-warning badge-status">Scheduled</span>
                                @elseif($coupon->end_date && $now > $coupon->end_date)
                                    <span class="badge bg-danger badge-status">Expired</span>
                                @else
                                    <span class="badge bg-success badge-status">Active</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.coupons.edit', $coupon->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-confirm-delete data-url="{{ route('admin.coupons.destroy', $coupon->id) }}" data-message="Delete this coupon?"><i class="bi bi-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-4 text-muted">No coupons found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $coupons->links() ?? '' }}</div>
    </div>
</div>
@endsection
