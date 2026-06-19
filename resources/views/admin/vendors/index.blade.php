@extends('layouts.admin')

@section('title', 'Manage Vendors')

@section('content')
    <div class="content-header d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-0">Vendors</h4>
            <small class="text-muted">Manage vendor registrations and stores</small>
        </div>
        <a href="{{ route('admin.vendors.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Add Vendor
        </a>
    </div>

    <div class="card card-dashboard">
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Search store or owner..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-search"></i></button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-admin mb-0">
                    <thead>
                        <tr>
                            <th>Store</th>
                            <th>Owner</th>
                            <th>Email</th>
                            <th>Products</th>
                            <th>Orders</th>
                            <th>Status</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vendors ?? [] as $vendor)
                            <tr>
                                <td class="fw-semibold">
                                    <a href="{{ route('admin.vendors.show', $vendor->id) }}" class="text-decoration-none">{{ $vendor->store_name }}</a>
                                </td>
                                <td><small>{{ $vendor->user->name ?? 'N/A' }}</small></td>
                                <td><small>{{ $vendor->email }}</small></td>
                                <td>{{ $vendor->products_count ?? 0 }}</td>
                                <td>{{ $vendor->orders_count ?? 0 }}</td>
                                <td>
                                    @php
                                        $statusColors = ['approved' => 'success', 'pending' => 'warning', 'rejected' => 'danger', 'suspended' => 'secondary'];
                                    @endphp
                                    <span class="badge bg-{{ $statusColors[$vendor->status] ?? 'secondary' }} badge-status">{{ ucfirst($vendor->status) }}</span>
                                </td>
                                <td><small>{{ $vendor->created_at->format('M d, Y') }}</small></td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.vendors.show', $vendor->id) }}" class="btn btn-sm btn-outline-info" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.vendors.edit', $vendor->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        @if($vendor->status === 'pending')
                                            <form action="{{ route('admin.vendors.approve', $vendor->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-success" title="Approve">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.vendors.reject', $vendor->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Reject" onclick="return confirm('Reject this vendor?')">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center py-4 text-muted">No vendors found</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $vendors->links() ?? '' }}</div>
        </div>
    </div>
@endsection
