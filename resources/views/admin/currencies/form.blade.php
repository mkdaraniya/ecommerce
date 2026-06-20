@extends('layouts.admin')

@section('title', isset($currency) ? 'Edit Currency' : 'Create Currency')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">{{ isset($currency) ? 'Edit Currency' : 'Create Currency' }}</h4>
    <small class="text-muted">{{ isset($currency) ? 'Update currency details' : 'Add a new currency' }}</small>
</div>

<div class="card card-dashboard">
    <div class="card-body">
        <form method="POST" action="{{ isset($currency) ? route('admin.currencies.update', $currency->id) : route('admin.currencies.store') }}">
            @csrf
            @if(isset($currency))@method('PUT')@endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Currency Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $currency->name ?? '') }}" required>
                    @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label">Code <span class="text-danger">*</span></label>
                    <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $currency->code ?? '') }}" required>
                    @error('code')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label">Symbol</label>
                    <input type="text" name="symbol" class="form-control" value="{{ old('symbol', $currency->symbol ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Exchange Rate <span class="text-danger">*</span></label>
                    <input type="number" step="0.0001" name="exchange_rate" class="form-control @error('exchange_rate') is-invalid @enderror" value="{{ old('exchange_rate', $currency->exchange_rate ?? 1) }}" required>
                    @error('exchange_rate')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-select">
                        <option value="1" {{ (old('is_active', $currency->is_active ?? 1) == 1) ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ (old('is_active', $currency->is_active ?? 1) == 0) ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label d-block">&nbsp;</label>
                    <div class="form-check form-switch">
                        <input type="hidden" name="is_default" value="0">
                        <input type="checkbox" name="is_default" class="form-check-input" value="1" {{ (old('is_default', $currency->is_default ?? 0) == 1) ? 'checked' : '' }}>
                        <label class="form-check-label">Set as Default</label>
                    </div>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-1"></i>{{ isset($currency) ? 'Update Currency' : 'Create Currency' }}
                </button>
                <a href="{{ route('admin.currencies.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
