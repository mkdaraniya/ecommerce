@extends('layouts.admin')

@section('title', 'Manage Currencies')

@section('content')
<div class="content-header d-flex justify-content-between align-items-center">
    <div>
        <h4 class="fw-bold mb-0">Currencies</h4>
        <small class="text-muted">Manage supported currencies</small>
    </div>
    <a href="{{ route('admin.currencies.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Add Currency
    </a>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-admin mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Code</th>
                        <th>Symbol</th>
                        <th>Rate</th>
                        <th>Default</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($currencies ?? [] as $currency)
                        <tr>
                            <td class="fw-semibold">{{ $currency->name }}</td>
                            <td><span class="badge bg-dark badge-status">{{ $currency->code }}</span></td>
                            <td>{{ $currency->symbol }}</td>
                            <td>{{ number_format($currency->exchange_rate, 4) }}</td>
                            <td>
                                @if($currency->is_default)
                                    <span class="badge bg-success badge-status">Default</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $currency->is_active ? 'success' : 'secondary' }} badge-status">
                                    {{ $currency->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.currencies.edit', $currency->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-confirm-delete data-url="{{ route('admin.currencies.destroy', $currency->id) }}" data-message="Delete this currency?"><i class="bi bi-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">No currencies found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $currencies->links() ?? '' }}</div>
    </div>
</div>
@endsection
