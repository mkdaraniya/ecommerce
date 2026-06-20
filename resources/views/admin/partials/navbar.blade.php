<nav class="navbar navbar-expand navbar-light bg-white navbar-admin px-4">
    <button class="btn btn-sm btn-outline-secondary sidebar-toggle me-3" type="button" onclick="document.querySelector('.sidebar').classList.toggle('show')">
        <i class="bi bi-list"></i>
    </button>

    <form class="d-none d-md-flex me-auto" action="{{ route('admin.products.index') }}" method="GET">
        <div class="input-group input-group-sm" style="max-width:300px;">
            <input type="text" name="q" class="form-control bg-light" placeholder="Search users, orders, products..." value="{{ request('q') }}">
            <input type="hidden" name="search" value="1">
            <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
        </div>
    </form>

    <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item dropdown">
            <a class="nav-link position-relative" href="#" id="notifDropdown" role="button" data-bs-toggle="dropdown">
                <i class="bi bi-bell fs-5"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill" style="font-size:10px;background:#dc3545;">
                    {{ $unreadNotifications ?? 3 }}
                </span>
            </a>
            <div class="dropdown-menu dropdown-menu-end" style="width:320px;" aria-labelledby="notifDropdown">
                <div class="dropdown-header d-flex justify-content-between align-items-center">
                    <strong>Notifications</strong>
                    <a href="#" class="small text-decoration-none">Mark all read</a>
                </div>
                <div class="dropdown-item small text-wrap" href="#">
                    <div class="d-flex gap-2">
                        <div><i class="bi bi-cart-check text-success"></i></div>
                        <div>
                            <span class="d-block">New order received</span>
                            <small class="text-muted">2 minutes ago</small>
                        </div>
                    </div>
                </div>
                <div class="dropdown-item small text-wrap" href="#">
                    <div class="d-flex gap-2">
                        <div><i class="bi bi-person-plus text-primary"></i></div>
                        <div>
                            <span class="d-block">New vendor registration</span>
                            <small class="text-muted">15 minutes ago</small>
                        </div>
                    </div>
                </div>
                <div class="dropdown-item small text-wrap" href="#">
                    <div class="d-flex gap-2">
                        <div><i class="bi bi-star text-warning"></i></div>
                        <div>
                            <span class="d-block">New product review</span>
                            <small class="text-muted">1 hour ago</small>
                        </div>
                    </div>
                </div>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item text-center small" href="{{ route('admin.notifications.index') }}">View all notifications</a>
            </div>
        </li>

        <li class="nav-item dropdown ms-2">
            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                <div class="rounded-circle d-flex align-items-center justify-content-center me-2 text-white" style="width:32px;height:32px;font-size:14px;background:#0d9488;">
                    {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                </div>
                <span class="d-none d-md-inline">{{ Auth::user()->name ?? 'Admin' }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profile</a></li>
                <li><a class="dropdown-item" href="{{ route('admin.settings.index') }}"><i class="bi bi-gear me-2"></i>Settings</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="{{ route('home') }}" target="_blank">
                        <i class="bi bi-eye me-2"></i>View Store
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">
                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                    </a>
                    <form id="admin-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>
        </li>
    </ul>
</nav>
