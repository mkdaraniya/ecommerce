@extends('layouts.frontend')

@section('title', 'Shop - '.config('app.name'))

@section('meta_description', 'Browse our complete collection of products from verified vendors.')

@section('content')
    @include('frontend.partials.breadcrumb', ['items' => [['label' => 'Shop']]])

    <section class="py-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 order-2 order-lg-1 mt-4 mt-lg-0">
                    @include('frontend.partials.sidebar-filter')
                </div>

                <div class="col-lg-9 order-1 order-lg-2">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <h4 class="fw-bold mb-0">Products</h4>
                        <div class="d-flex align-items-center gap-2">
                            <small class="text-muted">{{ $products->total() ?? 0 }} products found</small>
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-secondary active" id="gridView">
                                    <i class="fas fa-th"></i>
                                </button>
                                <button type="button" class="btn btn-outline-secondary" id="listView">
                                    <i class="fas fa-list"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    @if(request()->has('categories') || request()->has('brands') || request()->has('min_price') || request()->has('max_price') || request()->has('rating') || request()->has('q'))
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @if(request('q'))
                                <span class="badge bg-light text-dark border d-flex align-items-center gap-1 px-3 py-2">
                                    Search: "{{ request('q') }}"
                                    <a href="{{ url()->current() }}?{{ http_build_query(array_merge(request()->except('q', 'page'))) }}" class="text-muted ms-1"><i class="fas fa-times"></i></a>
                                </span>
                            @endif
                            @if(request('categories'))
                                @foreach((array)request('categories') as $cat)
                                    <span class="badge bg-light text-dark border d-flex align-items-center gap-1 px-3 py-2">
                                        {{ $cat }}
                                        @php
    $query = array_merge(
        request()->except('categories', 'page'),
        [
            'categories' => array_diff((array) request('categories'), [$cat])
        ]
    );
@endphp

<a href="{{ url()->current() }}?{{ http_build_query($query) }}" class="text-muted ms-1">
    <i class="fas fa-times"></i>
</a>

                                        {{-- <a href="{{ url()->current() }}?{{ http_build_query(array_merge(request()->except('categories', 'page'), ['categories' => array_diff((array)request('categories'), [$cat)]))) }}" class="text-muted ms-1"><i class="fas fa-times"></i></a> --}}
                                    </span>
                                @endforeach
                            @endif
                            @if(request('min_price') || request('max_price'))
                                <span class="badge bg-light text-dark border d-flex align-items-center gap-1 px-3 py-2">
                                    Price: {{ request('min_price') ?? '0' }} - {{ request('max_price') ?? 'any' }}
                                    <a href="{{ url()->current() }}?{{ http_build_query(request()->except(['min_price', 'max_price', 'page'])) }}" class="text-muted ms-1"><i class="fas fa-times"></i></a>
                                </span>
                            @endif
                            <a href="{{ url()->current() }}" class="badge bg-danger text-white text-decoration-none px-3 py-2">
                                <i class="fas fa-times me-1"></i>Clear All
                            </a>
                        </div>
                    @endif

                    @if(isset($products) && $products->count() > 0)
                        <div class="row g-3" id="productGrid">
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
                            <h4 class="mt-3">No Products Found</h4>
                            <p class="text-muted">Try adjusting your search or filter criteria.</p>
                            <a href="{{ url()->current() }}" class="btn btn-primary">Clear Filters</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        document.getElementById('gridView')?.addEventListener('click', function() {
            document.getElementById('productGrid').querySelectorAll('.col-6\\.col-md-4').forEach(el => {
                el.className = 'col-6 col-md-4';
            });
            this.classList.add('active');
            document.getElementById('listView').classList.remove('active');
        });
        document.getElementById('listView')?.addEventListener('click', function() {
            document.getElementById('productGrid').querySelectorAll('.col-6\\.col-md-4').forEach(el => {
                el.className = 'col-12';
            });
            this.classList.add('active');
            document.getElementById('gridView').classList.remove('active');
        });
    </script>
@endsection
