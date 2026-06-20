<nav class="sidebar bg-white border-end d-flex flex-column">
    <div class="sidebar-header d-flex align-items-center p-3 border-bottom">
        <i class="bi bi-shop fs-4" style="color:#0d9488;"></i>
        <span class="fw-bold fs-6 ms-2">{{ config('app.name') }}</span>
        <span class="badge ms-auto" style="background:#0d9488;">Admin</span>
    </div>

    <div class="px-3 py-2 text-muted small border-bottom d-flex align-items-center">
        <i class="bi bi-person-circle me-2"></i>
        <span class="text-truncate">{{ Auth::user()->name ?? 'Admin' }}</span>
        <a href="{{ route('home') }}" class="ms-auto text-muted" target="_blank" title="View Store">
            <i class="bi bi-box-arrow-up-right"></i>
        </a>
    </div>

    <div class="d-md-none p-2 border-bottom">
        <button class="btn btn-sm btn-outline-secondary w-100" onclick="document.querySelector('.sidebar').classList.toggle('show')">
            <i class="bi bi-x"></i> Close Menu
        </button>
    </div>

    <div class="nav py-2">
        <div class="nav-section">Main</div>

        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
            <i class="bi bi-people"></i> Users
        </a>
        <a class="nav-link {{ request()->routeIs('admin.vendors.*') ? 'active' : '' }}" href="{{ route('admin.vendors.index') }}">
            <i class="bi bi-shop"></i> Vendors
        </a>
        <a class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}" href="{{ route('admin.roles.index') }}">
            <i class="bi bi-shield-lock"></i> Roles &amp; Permissions
        </a>

        <div class="nav-section">Catalog</div>

        <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
            <i class="bi bi-box"></i> Products
        </a>
        <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
            <i class="bi bi-folder"></i> Categories
        </a>
        <a class="nav-link {{ request()->routeIs('admin.brands.*') ? 'active' : '' }}" href="{{ route('admin.brands.index') }}">
            <i class="bi bi-tag"></i> Brands
        </a>
        <a class="nav-link {{ request()->routeIs('admin.attributes.*') ? 'active' : '' }}" href="{{ route('admin.attributes.index') }}">
            <i class="bi bi-list-ul"></i> Attributes
        </a>

        <div class="nav-section">Sales</div>

        <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
            <i class="bi bi-truck"></i> Orders
        </a>
        <a class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}" href="{{ route('admin.payments.index') }}">
            <i class="bi bi-credit-card"></i> Payments
        </a>
        <a class="nav-link {{ request()->routeIs('admin.shipping.*') ? 'active' : '' }}" href="{{ route('admin.shipping.index') }}">
            <i class="bi bi-geo-alt"></i> Shipping
        </a>
        <a class="nav-link {{ request()->routeIs('admin.currencies.*') ? 'active' : '' }}" href="{{ route('admin.currencies.index') }}">
            <i class="bi bi-currency-dollar"></i> Currencies
        </a>
        <a class="nav-link {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}" href="{{ route('admin.coupons.index') }}">
            <i class="bi bi-percent"></i> Coupons
        </a>

        <div class="nav-section">Content</div>

        <a class="nav-link {{ request()->routeIs('admin.cms.*') ? 'active' : '' }}" href="{{ route('admin.cms.index') }}">
            <i class="bi bi-file-text"></i> CMS Pages
        </a>
        <a class="nav-link {{ request()->routeIs('admin.blog.*') ? 'active' : '' }}" href="{{ route('admin.blog.index') }}">
            <i class="bi bi-newspaper"></i> Blog
        </a>
        <a class="nav-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}" href="{{ route('admin.banners.index') }}">
            <i class="bi bi-images"></i> Banners
        </a>
        <a class="nav-link {{ request()->routeIs('admin.sliders.*') ? 'active' : '' }}" href="{{ route('admin.sliders.index') }}">
            <i class="bi bi-sliders"></i> Sliders
        </a>
        <a class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}" href="{{ route('admin.reviews.index') }}">
            <i class="bi bi-star"></i> Reviews
        </a>
        <a class="nav-link {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}" href="{{ route('admin.notifications.index') }}">
            <i class="bi bi-bell"></i> Notifications
        </a>

        <div class="nav-section">System</div>

        <a class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}">
            <i class="bi bi-gear"></i> Settings
        </a>
        <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.sales') }}">
            <i class="bi bi-graph-up"></i> Reports
        </a>
        <a class="nav-link {{ request()->routeIs('admin.activity-logs.*') ? 'active' : '' }}" href="{{ route('admin.activity-logs.index') }}">
            <i class="bi bi-clock-history"></i> Activity Logs
        </a>
        <a class="nav-link {{ request()->routeIs('admin.seo.*') ? 'active' : '' }}" href="{{ route('admin.seo.index') }}">
            <i class="bi bi-search"></i> SEO
        </a>
    </div>

    <div class="p-3 border-top mt-auto">
        <a class="btn btn-sm w-100" style="background:#0d9488;color:#fff;" href="{{ route('home') }}" target="_blank">
            <i class="bi bi-eye me-1"></i> View Store
        </a>
    </div>
</nav>
