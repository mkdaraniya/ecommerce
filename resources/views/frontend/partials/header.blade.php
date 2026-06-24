<header>
    {{-- <div class="top-bar bg-dark text-white py-2 d-none d-md-block">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <small><i class="fas fa-phone-alt me-1"></i> {{ config('settings.phone', '+1 234 567 890') }} | <i
                            class="fas fa-envelope me-1"></i>
                        {{ config('settings.email', 'support@example.com') }}</small>
                </div>
                <div class="col-md-6 text-end">
                    <div class="d-inline-block me-3">
                        <select class="form-select form-select-sm bg-dark text-white border-0 d-inline w-auto"
                            id="currencySelect" onchange="window.location = this.value;">
                            @php
                                $currencies = [
                                    'USD' => '$ USD',
                                    'EUR' => '€ EUR',
                                    'GBP' => '£ GBP',
                                    'INR' => '₹ INR',
                                ];
                                $currentCurrency = session('currency', 'USD');
                            @endphp
                            @foreach ($currencies as $code => $label)
                                <option value="{{ url('currency/' . $code) }}"
                                    {{ $currentCurrency == $code ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="d-inline-block">
                        <select class="form-select form-select-sm bg-dark text-white border-0 d-inline w-auto"
                            id="languageSelect" onchange="window.location = this.value;">
                            @php
                                $languages = [
                                    'en' => 'English',
                                    'es' => 'Español',
                                    'fr' => 'Français',
                                    'de' => 'Deutsch',
                                ];
                                $currentLang = app()->getLocale();
                            @endphp
                            @foreach ($languages as $code => $name)
                                <option value="{{ url('lang/' . $code) }}" {{ $currentLang == $code ? 'selected' : '' }}>
                                    {{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}

    <div class="main-header bg-white py-3 border-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-6 col-md-3">
                    <a href="{{ route('home') }}" class="text-decoration-none">
                        <h1 class="h4 mb-0 fw-bold text-dark">
                            <i class="fas fa-store text-primary me-2"></i>{{ config('app.name') }}
                        </h1>
                    </a>
                </div>

                <div class="col-md-6 d-none d-md-block">
                    <form action="{{ route('search') }}" method="GET" class="search-form">
                        <div class="input-group position-relative">
                            <select name="category" class="form-select form-select-sm bg-light"
                                style="max-width:150px;">
                                <option value="">All Categories</option>
                                @php
                                    $categories = \App\Models\Category::where('status', 'active')->get();
                                @endphp
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->slug }}"
                                        {{ request('category') == $cat->slug ? 'selected' : '' }}>{{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            <input type="text" name="q" class="form-control search-input" placeholder="Search products..."
                                value="{{ request('q') }}" autocomplete="off">
                            <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                            <div class="search-suggestions dropdown-menu w-100" style="display:none;top:100%;left:0;max-height:400px;overflow-y:auto;"></div>
                        </div>
                    </form>
                </div>

                <div class="col-6 col-md-3">
                    <div class="d-flex align-items-center justify-content-end gap-3">
                        <a href="{{ route('customer.wishlist') }}"
                            class="text-dark position-relative text-decoration-none">
                            <i class="fas fa-heart fs-5"></i>
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger wishlist-count"
                                id="wishlistCount">
                                {{ \App\Models\Wishlist::where('user_id', auth()->id())->count() ?? 0 }}
                            </span>
                        </a>

                        <a href="{{ route('compare.index') }}" class="text-dark position-relative text-decoration-none compare-link">
                            <i class="fas fa-sync-alt fs-5"></i>
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success compare-count"
                                id="compareCount">
                                {{ \App\Models\CompareList::where('user_id', auth()->id())->count() ?? 0 }}
                            </span>
                        </a>

                        <a href="{{ route('cart.index') }}" class="text-dark position-relative text-decoration-none">
                            <i class="fas fa-shopping-cart fs-5"></i>
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary cart-count"
                                id="cartCount">
                                @php
                                    try {
                                        $cartCount = app(\App\Services\Cart\CartService::class)->getCartCount();
                                    } catch (\Exception $e) {
                                        $cartCount = 0;
                                    }
                                @endphp
                                {{ $cartCount }}
                            </span>
                        </a>

                        @auth
                            <div class="dropdown">
                                <button class="btn btn-light dropdown-toggle d-flex align-items-center" type="button"
                                    id="userDropdown" data-bs-toggle="dropdown">
                                    <i class="fas fa-user-circle fs-5 me-1"></i>
                                    <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="{{ route('customer.dashboard') }}"><i
                                                class="fas fa-columns me-2"></i>Dashboard</a></li>
                                    <li><a class="dropdown-item" href="{{ route('customer.profile') }}"><i
                                                class="fas fa-user me-2"></i>My Profile</a></li>
                                    <li><a class="dropdown-item" href="{{ route('customer.orders.index') }}"><i
                                                class="fas fa-box me-2"></i>My Orders</a></li>
                                    <li><a class="dropdown-item" href="{{ route('customer.wishlist') }}"><i
                                                class="fas fa-heart me-2"></i>Wishlist</a></li>
                                    <li><a class="dropdown-item" href="{{ route('customer.profile') }}"><i
                                                class="fas fa-address-book me-2"></i>Addresses</a></li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    @if(Auth::user()->isAdmin())
                                        <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="fas fa-shield-alt me-2 text-danger"></i>Admin Panel</a></li>
                                    @endif
                                    @if(Auth::user()->isVendor())
                                        <li><a class="dropdown-item" href="{{ route('vendor.dashboard') }}"><i class="fas fa-store me-2 text-success"></i>Vendor Dashboard</a></li>
                                    @endif
                                    <li>
                                        <a class="dropdown-item" href="{{ route('logout') }}"
                                            onclick="event.preventDefault(); document.getElementById('logout-form-header').submit();">
                                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                                        </a>
                                        <form id="logout-form-header" action="{{ route('logout') }}" method="POST"
                                            class="d-none">@csrf</form>
                                    </li>
                                </ul>
                            </div>
                        @else
                            <div class="d-flex gap-2">
                                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Login</a>
                                <a href="{{ route('login') }}"
                                    class="btn btn-primary btn-sm d-none d-md-inline">Login</a>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-md-none bg-white border-bottom py-2">
        <div class="container">
            <form action="{{ route('search') }}" method="GET">
                <div class="input-group input-group-sm position-relative">
                    <input type="text" name="q" class="form-control search-input" placeholder="Search products..."
                        value="{{ request('q') }}" autocomplete="off">
                    <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                    <div class="search-suggestions dropdown-menu w-100" style="display:none;top:100%;left:0;max-height:350px;overflow-y:auto;"></div>
                </div>
            </form>
        </div>
    </div>
</header>
