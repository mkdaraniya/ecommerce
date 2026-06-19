@extends('layouts.frontend')

@section('title', 'Search Results for "'.e(request('q')).'" - '.config('app.name'))

@section('content')
    @include('frontend.partials.breadcrumb', ['items' => [
        ['label' => 'Search']
    ]])

    <section class="py-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    @include('frontend.partials.sidebar-filter')
                </div>

                <div class="col-lg-9">
                    <div class="mb-4">
                        <h4 class="fw-bold mb-1">Search Results</h4>
                        <p class="text-muted mb-0">
                            @if(request('q'))
                                Showing results for "<strong>{{ request('q') }}</strong>"
                            @endif
                            - {{ $products->total() ?? 0 }} products found
                        </p>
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
                            <i class="fas fa-search text-muted" style="font-size:4rem;"></i>
                            <h4 class="mt-3">No Results Found</h4>
                            <p class="text-muted">
                                We couldn't find any products matching "<strong>{{ request('q') }}</strong>".
                            </p>
                            <div class="row justify-content-center mt-4">
                                <div class="col-md-6">
                                    <form action="{{ route('search') }}" method="GET">
                                        <div class="input-group">
                                            <input type="text" name="q" class="form-control" placeholder="Try a different search..." value="{{ request('q') }}">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-search"></i>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="mt-4">
                                <h6 class="fw-semibold mb-2">Suggestions:</h6>
                                <ul class="list-unstyled text-muted small">
                                    <li><i class="fas fa-chevron-right me-1"></i>Check your spelling</li>
                                    <li><i class="fas fa-chevron-right me-1"></i>Try more general keywords</li>
                                    <li><i class="fas fa-chevron-right me-1"></i>Try fewer keywords</li>
                                    <li><i class="fas fa-chevron-right me-1"></i>Browse categories instead</li>
                                </ul>
                            </div>
                            <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">
                                <i class="fas fa-store me-2"></i>Browse All Products
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
