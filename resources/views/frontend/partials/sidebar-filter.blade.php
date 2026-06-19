<form action="{{ url()->current() }}" method="GET" id="filterForm">
    @if(request('q'))
        <input type="hidden" name="q" value="{{ request('q') }}">
    @endif

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white border-bottom">
            <h6 class="mb-0 fw-bold"><i class="fas fa-filter me-2"></i>Filters</h6>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label fw-semibold small">Sort By</label>
                <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="name_az" {{ request('sort') == 'name_az' ? 'selected' : '' }}>Name: A to Z</option>
                    <option value="name_za" {{ request('sort') == 'name_za' ? 'selected' : '' }}>Name: Z to A</option>
                    <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Top Rated</option>
                    <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Best Selling</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small">Price Range</label>
                <div class="d-flex gap-2">
                    <input type="number" name="min_price" class="form-control form-control-sm" placeholder="Min" value="{{ request('min_price') }}" onchange="this.form.submit()">
                    <span class="align-self-center">-</span>
                    <input type="number" name="max_price" class="form-control form-control-sm" placeholder="Max" value="{{ request('max_price') }}" onchange="this.form.submit()">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small">Categories</label>
                <div class="category-tree" style="max-height:200px;overflow-y:auto;">
                    @php
                        $rootCategories = \App\Models\Category::whereNull('parent_id')->where('status', 'active')->get();
                    @endphp
                    @foreach($rootCategories as $category)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="categories[]" value="{{ $category->slug }}"
                                id="cat_{{ $category->id }}"
                                {{ in_array($category->slug, (array)request('categories', [])) ? 'checked' : '' }}
                                onchange="this.form.submit()">
                            <label class="form-check-label small" for="cat_{{ $category->id }}">{{ $category->name }}</label>
                        </div>
                        @if($category->children->count() > 0)
                            @foreach($category->children as $child)
                                <div class="form-check ms-3">
                                    <input class="form-check-input" type="checkbox" name="categories[]" value="{{ $child->slug }}"
                                        id="cat_{{ $child->id }}"
                                        {{ in_array($child->slug, (array)request('categories', [])) ? 'checked' : '' }}
                                        onchange="this.form.submit()">
                                    <label class="form-check-label small" for="cat_{{ $child->id }}">{{ $child->name }}</label>
                                </div>
                            @endforeach
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small">Brands</label>
                @php
                    $brands = \App\Models\Brand::where('status', 'active')->get();
                @endphp
                @foreach($brands as $brand)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="brands[]" value="{{ $brand->slug }}"
                            id="brand_{{ $brand->id }}"
                            {{ in_array($brand->slug, (array)request('brands', [])) ? 'checked' : '' }}
                            onchange="this.form.submit()">
                        <label class="form-check-label small" for="brand_{{ $brand->id }}">{{ $brand->name }}</label>
                    </div>
                @endforeach
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small">Rating</label>
                @for($i = 5; $i >= 1; $i--)
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="rating" value="{{ $i }}"
                            id="rating_{{ $i }}"
                            {{ request('rating') == $i ? 'checked' : '' }}
                            onchange="this.form.submit()">
                        <label class="form-check-label small" for="rating_{{ $i }}">
                            @for($j = 1; $j <= 5; $j++)
                                <i class="fas fa-star {{ $j <= $i ? 'text-warning' : 'text-muted' }}" style="font-size:10px;"></i>
                            @endfor
                            @if($i == 1) & Up @endif
                        </label>
                    </div>
                @endfor
            </div>

            <button type="submit" class="btn btn-primary w-100 btn-sm">
                <i class="fas fa-search me-1"></i> Apply Filters
            </button>
            <a href="{{ url()->current() }}" class="btn btn-outline-secondary w-100 btn-sm mt-2">
                <i class="fas fa-times me-1"></i> Clear All
            </a>
        </div>
    </div>
</form>
