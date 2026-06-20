@extends('layouts.vendor')

@section('title', 'Shipping Settings')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">Shipping Settings</h4>
    <small class="text-muted">Manage your shipping methods and rates</small>
</div>

<div class="card card-vendor">
    <div class="card-body">
        <form method="POST" action="{{ route('vendor.shipping.update', 0) }}">
            @csrf

            <div class="table-responsive">
                <table class="table table-admin mb-0">
                    <thead>
                        <tr>
                            <th>Method</th>
                            <th>Cost</th>
                            <th>Est. Delivery</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($methods ?? [] as $method)
                            <tr>
                                <td class="fw-semibold">{{ $method->name }}</td>
                                <td>{{ number_format($method->cost, 2) }}</td>
                                <td><small>{{ $method->estimated_days ?? '-' }} days</small></td>
                                <td>
                                    <span class="badge bg-{{ $method->is_active ? 'success' : 'secondary' }} badge-status">
                                        {{ $method->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="form-check form-switch">
                                        <input type="hidden" name="methods[{{ $method->id }}][is_active]" value="0">
                                        <input type="checkbox" name="methods[{{ $method->id }}][is_active]" class="form-check-input" value="1" {{ $method->is_active ? 'checked' : '' }}>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-4 text-muted">No shipping methods available</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i>Save Settings</button>
            </div>
        </form>
    </div>
</div>
@endsection
