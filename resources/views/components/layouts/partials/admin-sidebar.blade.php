<aside class="sidebar-admin p-4 d-flex flex-column">
    <div class="d-flex align-items-center gap-2 mb-5">
        <img src="{{ asset('images/logo.jpeg') }}" alt="Logo" style="width: 42px; border-radius: 10px;">
        <div class="lh-1">
            <h5 class="mb-0 fw-bold" style="color: #00685F;">SanitRiver</h5>
            <small class="text-muted" style="font-size: 11px;">Administrator Panel</small>
        </div>
    </div>

    <nav class="nav flex-column nav-admin flex-grow-1">
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-chart-pie me-2" style="width: 20px;"></i> Dashboard
        </a>
        <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="fa-solid fa-users me-2" style="width: 20px;"></i> Kelola User
        </a>
        <a href="{{ route('admin.sungai.index') }}" class="nav-link {{ request()->routeIs('admin.sungai.*') ? 'active' : '' }}">
            <i class="fa-solid fa-water me-2" style="width: 20px;"></i> Kelola Data Sungai
        </a>
    </nav>

    <div class="border-top pt-3">
        <a href="/" class="btn btn-outline-secondary w-100 btn-sm rounded-3">
            <i class="fa-solid fa-arrow-left me-1"></i> Ke Halaman Utama
        </a>
    </div>
</aside>