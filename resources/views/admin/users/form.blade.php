@php
    $action = isset($user) ? route('admin.users.update', $user->id) : route('admin.users.store');
    $method = isset($user) ? 'PUT' : 'POST';
@endphp
<form action="{{ $action }}" method="POST" class="ajax-form" data-table="users-table">
    @csrf
    @method($method)
    <input type="hidden" name="_method" value="{{ $method }}">

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Full Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $user->name ?? '') }}" required>
            @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Email <span class="text-danger">*</span></label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email', $user->email ?? '') }}" required>
            @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Phone</label>
            <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror"
                value="{{ old('phone', $user->phone ?? '') }}">
            @error('phone')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Status</label>
            <select name="status" class="form-select @error('status') is-invalid @enderror">
                <option value="active" {{ (old('status', $user->status ?? '') == 'active') ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ (old('status', $user->status ?? '') == 'inactive') ? 'selected' : '' }}>Inactive</option>
                <option value="suspended" {{ (old('status', $user->status ?? '') == 'suspended') ? 'selected' : '' }}>Suspended</option>
            </select>
            @error('status')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label">Role</label>
            <select name="role" class="form-select @error('role') is-invalid @enderror">
                <option value="customer" {{ (old('role', $userRole ?? '') == 'customer') ? 'selected' : '' }}>Customer</option>
                <option value="vendor" {{ (old('role', $userRole ?? '') == 'vendor') ? 'selected' : '' }}>Vendor</option>
                <option value="admin" {{ (old('role', $userRole ?? '') == 'admin') ? 'selected' : '' }}>Admin</option>
            </select>
            @error('role')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>
        @if(!isset($user))
            <div class="col-md-6">
                <label class="form-label">Password <span class="text-danger">*</span></label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
        @else
            <div class="col-md-6">
                <label class="form-label">New Password (leave blank to keep current)</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Confirm New Password</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>
        @endif
    </div>

    <div class="mt-4 text-end">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg"></i> {{ isset($user) ? 'Update' : 'Create' }} User
        </button>
    </div>
</form>
