@extends('layouts.frontend')

@section('title', 'Contact Us - '.config('app.name'))
@section('meta_description', 'Get in touch with us. We are here to help you with any questions or concerns.')

@section('content')
    @include('frontend.partials.breadcrumb', ['items' => [['label' => 'Contact Us']]])

    <section class="py-4">
        <div class="container">
            <div class="text-center mb-5">
                <h1 class="fw-bold">Get in Touch</h1>
                <p class="text-muted">We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4"><i class="fas fa-paper-plane me-2 text-primary"></i>Send Us a Message</h5>

                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            <form action="{{ route('frontend.contact.submit') }}" method="POST">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Your Name *</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', auth()->user()->name ?? '') }}" required>
                                            @error('name')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email *</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', auth()->user()->email ?? '') }}" required>
                                            @error('email')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Phone</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                            <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}">
                                            @error('phone')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Subject *</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-tag"></i></span>
                                            <select name="subject" class="form-select @error('subject') is-invalid @enderror" required>
                                                <option value="">Select a subject</option>
                                                <option value="general" {{ old('subject') == 'general' ? 'selected' : '' }}>General Inquiry</option>
                                                <option value="order" {{ old('subject') == 'order' ? 'selected' : '' }}>Order Issue</option>
                                                <option value="product" {{ old('subject') == 'product' ? 'selected' : '' }}>Product Question</option>
                                                <option value="vendor" {{ old('subject') == 'vendor' ? 'selected' : '' }}>Vendor Support</option>
                                                <option value="refund" {{ old('subject') == 'refund' ? 'selected' : '' }}>Refund Request</option>
                                                <option value="other" {{ old('subject') == 'other' ? 'selected' : '' }}>Other</option>
                                            </select>
                                            @error('subject')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Message *</label>
                                        <textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="6" required>{{ old('message') }}</textarea>
                                        @error('message')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary btn-lg px-5">
                                            <i class="fas fa-paper-plane me-2"></i>Send Message
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4">Contact Information</h5>

                            <div class="d-flex gap-3 mb-3">
                                <div class="text-primary">
                                    <i class="fas fa-map-marker-alt fa-lg"></i>
                                </div>
                                <div>
                                    <h6 class="fw-semibold mb-1">Address</h6>
                                    <p class="text-muted small mb-0">{{ config('settings.address', '123 Market Street, Suite 100, New York, NY 10001') }}</p>
                                </div>
                            </div>

                            <div class="d-flex gap-3 mb-3">
                                <div class="text-primary">
                                    <i class="fas fa-phone fa-lg"></i>
                                </div>
                                <div>
                                    <h6 class="fw-semibold mb-1">Phone</h6>
                                    <p class="text-muted small mb-0">{{ config('settings.phone', '+1 (555) 123-4567') }}</p>
                                </div>
                            </div>

                            <div class="d-flex gap-3 mb-3">
                                <div class="text-primary">
                                    <i class="fas fa-envelope fa-lg"></i>
                                </div>
                                <div>
                                    <h6 class="fw-semibold mb-1">Email</h6>
                                    <p class="text-muted small mb-0">{{ config('settings.email', 'support@example.com') }}</p>
                                </div>
                            </div>

                            <div class="d-flex gap-3">
                                <div class="text-primary">
                                    <i class="fas fa-clock fa-lg"></i>
                                </div>
                                <div>
                                    <h6 class="fw-semibold mb-1">Business Hours</h6>
                                    <p class="text-muted small mb-0">
                                        Monday - Friday: 9:00 AM - 6:00 PM<br>
                                        Saturday: 10:00 AM - 4:00 PM<br>
                                        Sunday: Closed
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">Follow Us</h5>
                            <div class="d-flex gap-2">
                                <a href="#" class="btn btn-outline-primary rounded-circle" style="width:40px;height:40px;padding:8px 0;">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="#" class="btn btn-outline-info rounded-circle" style="width:40px;height:40px;padding:8px 0;">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="#" class="btn btn-outline-danger rounded-circle" style="width:40px;height:40px;padding:8px 0;">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="#" class="btn btn-outline-primary rounded-circle" style="width:40px;height:40px;padding:8px 0;">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                                <a href="#" class="btn btn-outline-danger rounded-circle" style="width:40px;height:40px;padding:8px 0;">
                                    <i class="fab fa-youtube"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
