@extends('layouts.frontend')

@section('title', 'Login - '.config('app.name'))

@section('content')
    @include('frontend.partials.breadcrumb', ['items' => [['label' => 'Login']]])

    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-5">
                            <div class="text-center mb-4">
                                <i class="fas fa-user-circle text-primary" style="font-size:3rem;"></i>
                                <h4 class="fw-bold mt-2">Welcome Back</h4>
                                <p class="text-muted">Sign in to your account</p>
                            </div>

                            <form method="POST" action="{{ route('frontend.login.post') }}">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label">Email Address</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus>
                                        @error('email')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                                        @error('password')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="remember">Remember Me</label>
                                    </div>
                                    <a href="{{ route('frontend.password.email') }}" class="text-decoration-none small">Forgot Password?</a>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 btn-lg">
                                    <i class="fas fa-sign-in-alt me-2"></i>Sign In
                                </button>
                            </form>

                            <div class="text-center mt-4">
                                <p class="text-muted mb-3">Or sign in with</p>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="#" class="btn btn-outline-dark btn-sm">
                                        <i class="fab fa-google me-1"></i> Google
                                    </a>
                                    <a href="#" class="btn btn-outline-dark btn-sm">
                                        <i class="fab fa-facebook-f me-1"></i> Facebook
                                    </a>
                                    <a href="#" class="btn btn-outline-dark btn-sm">
                                        <i class="fab fa-apple me-1"></i> Apple
                                    </a>
                                </div>
                            </div>

                            <hr class="my-4">

                            <p class="text-center mb-0">
                                Don't have an account?
                                <a href="{{ route('frontend.register') }}" class="fw-semibold text-decoration-none">Create one</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
