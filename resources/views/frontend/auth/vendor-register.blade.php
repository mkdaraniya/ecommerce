@extends('layouts.frontend')

@section('title', 'Vendor Registration - '.config('app.name'))

@section('content')
    @include('frontend.partials.breadcrumb', ['items' => [
        ['label' => 'Vendor Registration']
    ]])

    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="text-center mb-4">
                                <i class="fas fa-store text-teal" style="font-size:3rem; color: #0d9488;"></i>
                                <h4 class="fw-bold mt-2">Become a Vendor</h4>
                                <p class="text-muted">Start selling your products on our marketplace</p>
                            </div>

                            @if ($errors->any())
                                <div class="alert alert-danger d-flex align-items-center gap-2">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    <div>
                                        <strong>Please fix the following errors:</strong>
                                        <ul class="mb-0 ps-3">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('vendor.register.post') }}">
                                @csrf

                                <div class="bg-light rounded p-3 mb-3">
                                    <h6 class="fw-bold mb-3">
                                        <i class="fas fa-user me-1"></i>Account Information
                                    </h6>
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                                            @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                                            @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Password <span class="text-danger">*</span></label>
                                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                                            @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                            <input type="password" name="password_confirmation" class="form-control" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-white border rounded p-3 mb-3">
                                    <h6 class="fw-bold mb-3">
                                        <i class="fas fa-store me-1"></i>Store Information
                                    </h6>
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label class="form-label">Store Name <span class="text-danger">*</span></label>
                                            <input type="text" name="store_name" class="form-control @error('store_name') is-invalid @enderror" value="{{ old('store_name') }}" required>
                                            @error('store_name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label">Store Description</label>
                                            <textarea name="store_description" class="form-control @error('store_description') is-invalid @enderror" rows="3">{{ old('store_description') }}</textarea>
                                            @error('store_description')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                                            <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" required>
                                            @error('phone')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-teal w-100 btn-lg mt-2" style="background: #0d9488; color: #fff;">
                                    <i class="fas fa-store me-2"></i>Register as Vendor
                                </button>

                                <p class="text-center text-muted small mt-3">
                                    Already have an account? <a href="{{ route('login') }}">Login</a>
                                </p>
                                <p class="text-center text-muted small">
                                    Want to register as a customer? <a href="{{ route('register') }}">Customer Registration</a>
                                </p>
                                <div class="alert alert-success d-flex align-items-center gap-2 mt-3 mb-0">
                                    <i class="fas fa-check-circle"></i>
                                    <small>After registration, log in and access your <a href="{{ route('login') }}" class="fw-semibold">Vendor Dashboard</a> to manage products, orders, and more.</small>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
