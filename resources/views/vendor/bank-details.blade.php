@extends('layouts.vendor')

@section('title', 'Bank Details')

@section('content')
<div class="content-header">
    <h4 class="fw-bold mb-0">Bank Details</h4>
    <small class="text-muted">Manage your payout bank account</small>
</div>

<div class="card card-vendor">
    <div class="card-body">
        <form method="POST" action="{{ route('vendor.bank-details.update') }}">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Account Holder Name</label>
                    <input type="text" name="account_name" class="form-control @error('account_name') is-invalid @enderror" value="{{ old('account_name', $bankDetails->account_name ?? '') }}" required>
                    @error('account_name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Bank Name</label>
                    <input type="text" name="bank_name" class="form-control @error('bank_name') is-invalid @enderror" value="{{ old('bank_name', $bankDetails->bank_name ?? '') }}" required>
                    @error('bank_name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Account Number</label>
                    <input type="text" name="account_number" class="form-control @error('account_number') is-invalid @enderror" value="{{ old('account_number', $bankDetails->account_number ?? '') }}" required>
                    @error('account_number')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Routing Number</label>
                    <input type="text" name="routing_number" class="form-control" value="{{ old('routing_number', $bankDetails->routing_number ?? '') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">IBAN</label>
                    <input type="text" name="iban" class="form-control" value="{{ old('iban', $bankDetails->iban ?? '') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">SWIFT Code</label>
                    <input type="text" name="swift_code" class="form-control" value="{{ old('swift_code', $bankDetails->swift_code ?? '') }}">
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i>Save Bank Details</button>
            </div>
        </form>
    </div>
</div>
@endsection
