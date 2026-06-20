@extends('layouts.frontend')

@section('title', ($category->meta_title ?? $category->name).' - '.config('app.name'))
@section('meta_description', $category->meta_description ?? Str::limit(strip_tags($category->description), 160))
@section('meta_keywords', $category->meta_keywords ?? '')

@section('content')
    @include('frontend.partials.breadcrumb', ['items' => [
        ['label' => 'Shop', 'url' => route('products.index')],
        ['label' => $category->name]
    ]])

    @if($category->image)
        <section class="category-banner position-relative overflow-hidden" style="max-height:300px;">
            <img src="{{ imageUrl($category->image, 'category') }}" alt="{{ $category->name }}" class="w-100" style="object-fit:cover;max-height:300px;">
            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background:rgba(0,0,0,.4);">
                <div class="container text-white">
                    <h1 class="fw-bold">{{ $category->name }}</h1>
                    <p class="mb-0">{{ $category->description }}</p>
                </div>
            </div>
        </section>
    @else
        <section class="bg-light py-4">
            <div class="container">
                <h1 class="fw-bold">{{ $category->name }}</h1>
                @if($category->description)
                    <p class="text-muted mb-0">{{ $category->description }}</p>
                @endif
            </div>
        </section>
    @endif

    @if($category->children->count() > 0)
        <section class="py-4">
            <div class="container">
                <h5 class="fw-bold mb-3">Subcategories</h5>
                <div class="row g-2">
                    @foreach($category->children as $child)
                        <div class="col-6 col-md-3 col-lg-2">
                            <a href="{{ route('categories.show', $child->slug) }}" class="text-decoration-none">
                                <div class="card border-0 bg-light text-center p-3 h-100">
                                    <i class="{{ $child->icon ?? 'fas fa-folder' }} text-primary mb-2" style="font-size:1.5rem;"></i>
                                    <h6 class="mb-0 small">{{ $child->name }}</h6>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="py-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    @include('frontend.partials.sidebar-filter')
                </div>
                <div class="col-lg-9">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">{{ $category->name }} Products</h5>
                        <small class="text-muted">{{ $products->total() ?? 0 }} products</small>
                    </div>

                    @if(isset($products) && $products->count() > 0)
                        <div class="row g-3">
                            @foreach($products as $product)
                                <div class="col-6 col-md-4">
                                    @include('frontend.partials.product-card', ['product' => $product])
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4">
                            {{ $products->appends(request()->query())->links('frontend.partials.pagination') }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-box-open text-muted" style="font-size:4rem;"></i>
                            <h5 class="mt-3">No Products Found</h5>
                            <p class="text-muted">No products in this category yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
