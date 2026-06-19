@extends('layouts.admin')

@section('title', isset($vendor) ? 'Edit Vendor' : 'Create Vendor')

@section('content')
    <div class="content-header">
        <h4 class="fw-bold mb-0">{{ isset($vendor) ? 'Edit Vendor' : 'Create Vendor' }}</h4>
        <small class="text-muted">{{ isset($vendor) ? 'Update vendor store information' : 'Register a new vendor' }}</small>
    </div>

    <div class="card card-dashboard">
        <div class="card-body">
            <form method="POST" action="{{ isset($vendor) ? route('admin.vendors.update', $vendor->id) : route('admin.vendors.store') }}" enctype="multipart/form-data">
                @csrf
                @if(isset($vendor))@method('PUT')@endif

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Store Name</label>
                        <input type="text" name="store_name" class="form-control @error('store_name') is-invalid @enderror"
                            value="{{ old('store_name', $vendor->store_name ?? '') }}" required>
                        @error('store_name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Slug</label>
                        <input type="text" name="slug" class="form-control" value="{{ old('slug', $vendor->slug ?? '') }}" placeholder="Auto-generated if empty">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Vendor Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $vendor->email ?? '') }}" required>
                        @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="tel" name="phone" class="form-control" value="{{ old('phone', $vendor->phone ?? '') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $vendor->description ?? '') }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Logo</label>
                        <input type="file" name="logo" class="form-control">
                        @if(isset($vendor) && $vendor->logo)
                            <small class="text-muted">Current: <a href="{{ asset($vendor->logo) }}" target="_blank">View</a></small>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Banner</label>
                        <input type="file" name="banner" class="form-control">
                        @if(isset($vendor) && $vendor->banner)
                            <small class="text-muted">Current: <a href="{{ asset($vendor->banner) }}" target="_blank">View</a></small>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Website</label>
                        <input type="url" name="website" class="form-control" value="{{ old('website', $vendor->website ?? '') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="pending" {{ (old('status', $vendor->status ?? '') == 'pending') ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ (old('status', $vendor->status ?? '') == 'approved') ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ (old('status', $vendor->status ?? '') == 'rejected') ? 'selected' : '' }}>Rejected</option>
                            <option value="suspended" {{ (old('status', $vendor->status ?? '') == 'suspended') ? 'selected' : '' }}>Suspended</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Commission Rate (%)</label>
                        <input type="number" step="0.01" name="commission_rate" class="form-control" value="{{ old('commission_rate', $vendor->commission_rate ?? 10) }}">
                    </div>
                </div>

                <hr>
                <h6 class="fw-bold mb-3">Owner Information</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Assign to User</label>
                        <select name="user_id" class="form-select">
                            <option value="">Select user (optional)</option>
                            @foreach($users ?? [] as $user)
                                <option value="{{ $user->id }}" {{ old('user_id', $vendor->user_id ?? '') == $user->id ? 'selected' : '' }}>{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Bank Account Name</label>
                        <input type="text" name="bank_account_name" class="form-control" value="{{ old('bank_account_name', $vendor->bank_account_name ?? '') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Bank Name</label>
                        <input type="text" name="bank_name" class="form-control" value="{{ old('bank_name', $vendor->bank_name ?? '') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Bank Account Number</label>
                        <input type="text" name="bank_account_number" class="form-control" value="{{ old('bank_account_number', $vendor->bank_account_number ?? '') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Bank Routing Number</label>
                        <input type="text" name="bank_routing_number" class="form-control" value="{{ old('bank_routing_number', $vendor->bank_routing_number ?? '') }}">
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i>{{ isset($vendor) ? 'Update Vendor' : 'Create Vendor' }}
                    </button>
                    <a href="{{ route('admin.vendors.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
