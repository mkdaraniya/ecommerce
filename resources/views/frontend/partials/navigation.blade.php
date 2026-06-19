<nav class="navbar navbar-expand-md navbar-light bg-white border-bottom shadow-sm sticky-top">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="fas fa-home"></i> Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                        <i class="fas fa-store"></i> Shop
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="#" id="categoriesDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-list"></i> Categories
                    </a>
                    <ul class="dropdown-menu">
                        @php
                            $parentCategories = \App\Models\Category::whereNull('parent_id')->where('status', 'active')->get();
                        @endphp
                        @foreach($parentCategories as $cat)
                            @if($cat->children->count() > 0)
                                <li class="dropdown dropend">
                                    <a class="dropdown-item dropdown-toggle" href="{{ route('categories.show', $cat->slug) }}">
                                        {{ $cat->name }}
                                    </a>
                                    <ul class="dropdown-menu">
                                        @foreach($cat->children as $child)
                                            <li><a class="dropdown-item" href="{{ route('categories.show', $child->slug) }}">{{ $child->name }}</a></li>
                                        @endforeach
                                    </ul>
                                </li>
                            @else
                                <li><a class="dropdown-item" href="{{ route('categories.show', $cat->slug) }}">{{ $cat->name }}</a></li>
                            @endif
                        @endforeach
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('products.index') }}">View All</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('brands.*') ? 'active' : '' }}" href="#">
                        <i class="fas fa-tag"></i> Brands
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('vendors.*') ? 'active' : '' }}" href="#">
                        <i class="fas fa-handshake"></i> Vendors
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('blog.*') ? 'active' : '' }}" href="{{ route('blog.index') }}">
                        <i class="fas fa-blog"></i> Blog
                    </a>
                </li>

                @php
                    $pages = \App\Models\Page::where('status', 'published')->get();
                @endphp
                @if($pages->count() > 0)
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="pagesDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-file"></i> Pages
                        </a>
                        <ul class="dropdown-menu">
                            @foreach($pages as $page)
                                <li><a class="dropdown-item" href="{{ route('pages.show', $page->slug) }}">{{ $page->title }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                @endif

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact*') ? 'active' : '' }}" href="{{ route('contact') }}">
                        <i class="fas fa-envelope"></i> Contact
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav">
                @auth
                    @if(Auth::user()->hasRole('admin'))
                        <li class="nav-item">
                            <a class="nav-link text-primary" href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-user-shield"></i> Admin
                            </a>
                        </li>
                    @endif
                    @if(Auth::user()->hasRole('vendor'))
                        <li class="nav-item">
                            <a class="nav-link text-success" href="{{ route('vendor.dashboard') }}">
                                <i class="fas fa-store-alt"></i> Vendor
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>
        </div>
    </div>
</nav>
