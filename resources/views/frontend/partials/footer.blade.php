<footer class="bg-dark text-white pt-5 pb-3">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <h5 class="fw-bold mb-3">
                    <i class="fas fa-store text-primary me-2"></i>{{ config('app.name') }}
                </h5>
                <p class="text-white-50 small">
                    {{ config('settings.footer_description', 'Your trusted marketplace for quality products from verified vendors worldwide.') }}
                </p>
                <div class="d-flex gap-2 mt-3">
                    <a href="#" class="btn btn-outline-light btn-sm rounded-circle" style="width:36px;height:36px;padding:6px 0;">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="btn btn-outline-light btn-sm rounded-circle" style="width:36px;height:36px;padding:6px 0;">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="btn btn-outline-light btn-sm rounded-circle" style="width:36px;height:36px;padding:6px 0;">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="btn btn-outline-light btn-sm rounded-circle" style="width:36px;height:36px;padding:6px 0;">
                        <i class="fab fa-youtube"></i>
                    </a>
                    <a href="#" class="btn btn-outline-light btn-sm rounded-circle" style="width:36px;height:36px;padding:6px 0;">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="fw-bold text-uppercase small mb-3">Quick Links</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Home</a></li>
                    <li class="mb-2"><a href="{{ route('products.index') }}" class="text-white-50 text-decoration-none">Shop</a></li>
                    <li class="mb-2"><a href="{{ route('blog.index') }}" class="text-white-50 text-decoration-none">Blog</a></li>
                    <li class="mb-2"><a href="{{ route('sitemap') }}" class="text-white-50 text-decoration-none">Sitemap</a></li>
                    <li class="mb-2"><a href="{{ route('pages.show', 'about-us') }}" class="text-white-50 text-decoration-none">About Us</a></li>
                    <li class="mb-2"><a href="{{ route('contact') }}" class="text-white-50 text-decoration-none">Contact Us</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="fw-bold text-uppercase small mb-3">Customer Service</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Help Center</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Shipping & Delivery</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Returns & Exchanges</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Payment Methods</a></li>
                    <li class="mb-2"><a href="{{ route('pages.show', 'privacy-policy') }}" class="text-white-50 text-decoration-none">Privacy Policy</a></li>
                    <li class="mb-2"><a href="{{ route('pages.show', 'terms-conditions') }}" class="text-white-50 text-decoration-none">Terms & Conditions</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="fw-bold text-uppercase small mb-3">Newsletter</h6>
                <p class="text-white-50 small">Subscribe to get special offers, free giveaways, and exclusive deals.</p>
                <form action="#" method="POST" class="newsletter-form">
                    @csrf
                    <div class="input-group mb-3">
                        <input type="email" name="email" class="form-control form-control-sm" placeholder="Your email address" required>
                        <button class="btn btn-primary btn-sm" type="submit"><i class="fas fa-paper-plane"></i></button>
                    </div>
                </form>
                <h6 class="fw-bold text-uppercase small mb-2 mt-4">We Accept</h6>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge bg-white text-dark p-2"><i class="fab fa-cc-visa fa-2x"></i></span>
                    <span class="badge bg-white text-dark p-2"><i class="fab fa-cc-mastercard fa-2x"></i></span>
                    <span class="badge bg-white text-dark p-2"><i class="fab fa-cc-amex fa-2x"></i></span>
                    <span class="badge bg-white text-dark p-2"><i class="fab fa-cc-paypal fa-2x"></i></span>
                    <span class="badge bg-white text-dark p-2"><i class="fab fa-cc-discover fa-2x"></i></span>
                </div>
            </div>
        </div>

        <hr class="my-4 border-secondary">

        <div class="row">
            <div class="col-md-6 text-center text-md-start">
                <small class="text-white-50">
                    &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                </small>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <small class="text-white-50">
                    <a href="{{ route('pages.show', 'privacy-policy') }}" class="text-white-50 text-decoration-none me-2">Privacy</a>
                    <a href="{{ route('pages.show', 'terms-conditions') }}" class="text-white-50 text-decoration-none me-2">Terms</a>
                    <a href="{{ route('sitemap') }}" class="text-white-50 text-decoration-none">Sitemap</a>
                </small>
            </div>
        </div>

        <div class="text-center mt-3 pt-3 border-top border-secondary">
            <small class="text-warning">
                <i class="fas fa-info-circle me-1"></i>This is a demo site &mdash; Created by <a href="https://milinddaraniya.com" target="_blank" class="text-warning text-decoration-none fw-semibold">Milind Daraniya</a>
            </small>
        </div>
    </div>
</footer>
