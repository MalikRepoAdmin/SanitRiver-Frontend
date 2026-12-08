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

    <div class="mt-auto pt-3 border-top">
        <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Keluar dari sesi Administrator?')">
            @csrf
            <button type="submit" class="btn btn-outline-danger w-100 d-flex align-items-center justify-content-center gap-2 py-2" style="font-size: 13px; border-radius: 10px;">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Keluar & Ke Halaman Utama</span>
            </button>
        </form>
    </div>
</aside>