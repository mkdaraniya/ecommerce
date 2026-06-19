@extends('layouts.frontend')

@section('title', config('app.name').' - Best Multi-Vendor Marketplace')

@section('meta_description', 'Discover amazing products from trusted vendors at the best prices. Shop electronics, fashion, home goods and more.')

@section('og_tags')
    <meta property="og:title" content="{{ config('app.name') }} - Best Multi-Vendor Marketplace">
    <meta property="og:description" content="Discover amazing products from trusted vendors.">
    <meta property="og:image" content="{{ asset('images/og-home.jpg') }}">
    <meta property="og:type" content="website">
@endsection

@section('content')
    <section class="hero-section bg-dark position-relative overflow-hidden">
        <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="container py-5" style="min-height:450px;">
                        <div class="row align-items-center">
                            <div class="col-lg-6 text-white">
                                <span class="badge bg-primary mb-3">Summer Sale</span>
                                <h1 class="display-4 fw-bold">Up to 50% Off</h1>
                                <p class="lead">Discover amazing deals from top vendors across all categories.</p>
                                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg px-4">Shop Now</a>
                            </div>
                            <div class="col-lg-6 text-center d-none d-lg-block">
                                <i class="fas fa-shopping-bag text-white-50" style="font-size:200px;opacity:.15;"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="container py-5" style="min-height:450px;">
                        <div class="row align-items-center">
                            <div class="col-lg-6 text-white">
                                <span class="badge bg-success mb-3">New Arrivals</span>
                                <h1 class="display-4 fw-bold">Fresh Products Daily</h1>
                                <p class="lead">Be the first to discover new products from our verified vendors.</p>
                                <a href="{{ route('products.index') }}?sort=newest" class="btn btn-success btn-lg px-4">View New Arrivals</a>
                            </div>
                            <div class="col-lg-6 text-center d-none d-lg-block">
                                <i class="fas fa-box-open text-white-50" style="font-size:200px;opacity:.15;"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="container py-5" style="min-height:450px;">
                        <div class="row align-items-center">
                            <div class="col-lg-6 text-white">
                                <span class="badge bg-warning text-dark mb-3">Vendor Spotlight</span>
                                <h1 class="display-4 fw-bold">Support Small Business</h1>
                                <p class="lead">Shop from independent vendors and enjoy unique products.</p>
                                <a href="#vendors" class="btn btn-warning btn-lg px-4 text-dark">Meet Our Vendors</a>
                            </div>
                            <div class="col-lg-6 text-center d-none d-lg-block">
                                <i class="fas fa-handshake text-white-50" style="font-size:200px;opacity:.15;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </section>

    @php
        $featuredCategories = \App\Models\Category::where('is_featured', true)->where('status', 'active')->take(6)->get();
        if($featuredCategories->count() < 6) {
            $featuredCategories = \App\Models\Category::where('status', 'active')->take(6)->get();
        }
    @endphp
    @if($featuredCategories->count() > 0)
        <section class="py-5 bg-white">
            <div class="container">
                <div class="text-center mb-4">
                    <h2 class="fw-bold">Shop by Category</h2>
                    <p class="text-muted">Browse our wide selection of categories</p>
                </div>
                <div class="row g-3">
                    @foreach($featuredCategories as $category)
                        <div class="col-6 col-md-4 col-lg-2">
                            <a href="{{ route('categories.show', $category->slug) }}" class="text-decoration-none">
                                <div class="card border-0 shadow-sm text-center p-3 h-100 category-card">
                                    <div class="mb-2">
                                        <i class="{{ $category->icon ?? 'fas fa-tag' }} text-primary" style="font-size:2rem;"></i>
                                    </div>
                                    <h6 class="mb-0 small fw-semibold">{{ $category->name }}</h6>
                                    <small class="text-muted">{{ $category->products_count ?? 0 }} items</small>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @php
        $bestSellers = \App\Models\Product::where('is_bestseller', true)->where('status', 'active')->take(8)->get();
        if($bestSellers->count() < 8) {
            $bestSellers = \App\Models\Product::where('status', 'active')->inRandomOrder()->take(8)->get();
        }
    @endphp
    @if($bestSellers->count() > 0)
        <section class="py-5 bg-light">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold mb-0">Best Selling Products</h2>
                        <p class="text-muted">Top products loved by customers</p>
                    </div>
                    <a href="{{ route('products.index') }}?sort=popular" class="btn btn-outline-primary btn-sm">View All</a>
                </div>
                <div class="row g-3">
                    @foreach($bestSellers as $product)
                        <div class="col-6 col-md-4 col-lg-3">
                            @include('frontend.partials.product-card', ['product' => $product])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @php
        $newArrivals = \App\Models\Product::where('is_new', true)->where('status', 'active')->latest()->take(8)->get();
        if($newArrivals->count() < 8) {
            $newArrivals = \App\Models\Product::where('status', 'active')->latest()->take(8)->get();
        }
    @endphp
    @if($newArrivals->count() > 0)
        <section class="py-5 bg-white">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold mb-0">New Arrivals</h2>
                        <p class="text-muted">Fresh products just added</p>
                    </div>
                    <a href="{{ route('products.index') }}?sort=newest" class="btn btn-outline-primary btn-sm">View All</a>
                </div>
                <div class="row g-3">
                    @foreach($newArrivals as $product)
                        <div class="col-6 col-md-4 col-lg-3">
                            @include('frontend.partials.product-card', ['product' => $product])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @php
        $featuredProducts = \App\Models\Product::where('is_featured', true)->where('status', 'active')->take(8)->get();
        if($featuredProducts->count() < 8) {
            $featuredProducts = \App\Models\Product::where('status', 'active')->inRandomOrder()->take(8)->get();
        }
    @endphp
    @if($featuredProducts->count() > 0)
        <section class="py-5 bg-light">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold mb-0">Featured Products</h2>
                        <p class="text-muted">Hand-picked products for you</p>
                    </div>
                    <a href="{{ route('products.index') }}?sort=rating" class="btn btn-outline-primary btn-sm">View All</a>
                </div>
                <div class="row g-3">
                    @foreach($featuredProducts as $product)
                        <div class="col-6 col-md-4 col-lg-3">
                            @include('frontend.partials.product-card', ['product' => $product])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="py-5">
        <div class="container">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="card border-0 text-white overflow-hidden" style="background:linear-gradient(135deg,#667eea,#764ba2);">
                        <div class="card-body p-5">
                            <h3 class="fw-bold">Become a Vendor</h3>
                            <p>Start selling your products to thousands of customers. Join our marketplace today.</p>
                            <a href="#" class="btn btn-light btn-lg px-4">Register Now</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 text-white overflow-hidden" style="background:linear-gradient(135deg,#f093fb,#f5576c);">
                        <div class="card-body p-5">
                            <h3 class="fw-bold">Special Offers</h3>
                            <p>Get exclusive discounts and offers. Subscribe to our newsletter.</p>
                            <a href="#" class="btn btn-light btn-lg px-4">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @php
        $brands = \App\Models\Brand::where('status', 'active')->take(12)->get();
    @endphp
    @if($brands->count() > 0)
        <section class="py-5 bg-light">
            <div class="container">
                <div class="text-center mb-4">
                    <h2 class="fw-bold">Shop by Brand</h2>
                    <p class="text-muted">Trusted brands we work with</p>
                </div>
                <div class="row g-3 align-items-center">
                    @foreach($brands as $brand)
                        <div class="col-4 col-md-2 text-center">
                            <div class="p-3 bg-white rounded shadow-sm">
                                <img src="{{ asset($brand->logo ?? 'images/brand-placeholder.png') }}" alt="{{ $brand->name }}" class="img-fluid" style="max-height:50px;filter:grayscale(100%);opacity:.6;transition:all .3s;">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="py-5" style="background:linear-gradient(135deg,#1e293b,#0f172a);">
        <div class="container text-center text-white">
            <h2 class="fw-bold mb-3">Subscribe to Our Newsletter</h2>
            <p class="text-white-50 mb-4">Get the latest updates on new products and exclusive offers.</p>
            <form action="#" method="POST" class="row g-2 justify-content-center">
                @csrf
                <div class="col-md-5">
                    <input type="email" name="email" class="form-control form-control-lg" placeholder="Your email address" required>
                </div>
                <div class="col-md-auto">
                    <button type="submit" class="btn btn-primary btn-lg px-4">Subscribe</button>
                </div>
            </form>
        </div>
    </section>
@endsection

@section('styles')
    <style>
        .category-card {
            transition: transform .3s, box-shadow .3s;
            cursor: pointer;
        }
        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.1) !important;
        }
        .hero-section {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        }
    </style>
@endsection
