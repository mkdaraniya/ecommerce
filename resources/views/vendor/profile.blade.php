@extends('layouts.vendor')

@section('title', 'Profile Settings')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">Profile Settings</h4>
    <small class="text-muted">Manage your vendor profile</small>
</div>

<div class="card card-vendor">
    <div class="card-body">
        <form method="POST" action="{{ route('vendor.profile.update') }}" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Store Name</label>
                    <input type="text" name="store_name" class="form-control @error('store_name') is-invalid @enderror" value="{{ old('store_name', $vendor->store_name ?? '') }}" required>
                    @error('store_name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Store Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $vendor->email ?? '') }}" required>
                    @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="tel" name="phone" class="form-control" value="{{ old('phone', $vendor->phone ?? '') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Website</label>
                    <input type="url" name="website" class="form-control" value="{{ old('website', $vendor->website ?? '') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Store Logo</label>
                    <input type="file" name="logo" class="form-control">
                    @if($vendor->logo)
                        <small class="text-muted">Current: <a href="{{ asset($vendor->logo) }}" target="_blank">View</a></small>
                    @endif
                </div>
                <div class="col-md-6">
                    <label class="form-label">Store Banner</label>
                    <input type="file" name="banner" class="form-control">
                    @if($vendor->banner)
                        <small class="text-muted">Current: <a href="{{ asset($vendor->banner) }}" target="_blank">View</a></small>
                    @endif
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4">{{ old('description', $vendor->description ?? '') }}</textarea>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i>Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection
