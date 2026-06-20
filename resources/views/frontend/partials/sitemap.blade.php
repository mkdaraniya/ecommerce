@extends('layouts.frontend')

@section('title', 'Sitemap - '.config('app.name'))
@section('meta_description', 'Browse all pages, categories, and products on our marketplace.')

@section('content')
    @include('frontend.partials.breadcrumb', ['items' => [['label' => 'Sitemap']]])

    <section class="py-4">
        <div class="container">
            <h1 class="fw-bold mb-4">Sitemap</h1>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-file me-2 text-primary"></i>Pages</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
                                <li class="mb-2"><a href="{{ route('products.index') }}" class="text-decoration-none">Shop</a></li>
                                <li class="mb-2"><a href="{{ route('blog.index') }}" class="text-decoration-none">Blog</a></li>
                                <li class="mb-2"><a href="{{ route('compare.index') }}" class="text-decoration-none">Compare Products</a></li>
                                <li class="mb-2"><a href="{{ route('contact') }}" class="text-decoration-none">Contact Us</a></li>
                                <li class="mb-2"><a href="{{ route('vendor.register') }}" class="text-decoration-none">Become a Vendor</a></li>
                                @foreach($pages as $page)
                                    <li class="mb-2"><a href="{{ route('pages.show', $page->slug) }}" class="text-decoration-none">{{ $page->title }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-folder me-2 text-primary"></i>Categories</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0">
                                @foreach($categories as $category)
                                    <li class="mb-2">
                                        <a href="{{ route('categories.show', $category->slug) }}" class="text-decoration-none">{{ $category->name }}</a>
                                        @if($category->children->count() > 0)
                                            <ul class="list-unstyled ms-3 mt-1">
                                                @foreach($category->children as $child)
                                                    <li class="mb-1"><a href="{{ route('categories.show', $child->slug) }}" class="text-decoration-none small">{{ $child->name }}</a></li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-box me-2 text-primary"></i>Latest Products</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0">
                                @foreach($products->take(20) as $product)
                                    <li class="mb-2">
                                        <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none small">{{ $product->name }}</a>
                                    </li>
                                @endforeach
                            </ul>
                            @if($products->count() > 20)
                                <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-primary mt-2">View All Products</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
