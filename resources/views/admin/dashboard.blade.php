<x-layouts.admin title="Dashboard Admin - SanitRiver">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Dashboard Administrator</h4>
        <p class="text-muted mb-0" style="font-size: 14px;">Ringkasan data pengguna dan pelaporan kondisi sungai SanitRiver.</p>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card card-admin p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: #d0efeb; color: #00685F;">
                        <i class="fa-solid fa-users fs-5"></i>
                    </div>
                    <span class="badge rounded-pill" style="background-color: #e6f4f1; color: #00685F;">Aktif</span>
                </div>
                <h2 class="fw-bold mb-1">{{ number_format($totalUsers ?? 0, 0, ',', '.') }}</h2>
                <p class="text-muted mb-0" style="font-size: 14px;">Total Pengguna Terdaftar</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-admin p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: #dbeafe; color: #1e40af;">
                        <i class="fa-solid fa-water fs-5"></i>
                    </div>
                    <span class="badge rounded-pill" style="background-color: #dbeafe; color: #1e40af;">Terdata</span>
                </div>
                <h2 class="fw-bold mb-1">{{ number_format($totalSungai ?? 0, 0, ',', '.') }}</h2>
                <p class="text-muted mb-0" style="font-size: 14px;">Total Titik Sungai</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-admin p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: #ffe4e6; color: #be123c;">
                        <i class="fa-solid fa-triangle-exclamation fs-5"></i>
                    </div>
                    <span class="badge rounded-pill" style="background-color: #ffe4e6; color: #be123c;">Prioritas</span>
                </div>
                <h2 class="fw-bold mb-1">{{ number_format($totalTercemar ?? 0, 0, ',', '.') }}</h2>
                <p class="text-muted mb-0" style="font-size: 14px;">Laporan Sungai Tercemar</p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card card-admin p-4">
                <h6 class="fw-bold mb-3">Akses Cepat Manajemen</h6>
                <div class="d-flex flex-column gap-2">
                    <a href="{{ route('admin.users.create') }}" class="btn btn-light border text-start py-3 px-3 rounded-3 d-flex justify-content-between align-items-center">
                        <span><i class="fa-solid fa-user-plus me-2" style="color: #00685F;"></i> Tambah User Baru</span>
                        <i class="fa-solid fa-chevron-right text-muted" style="font-size: 12px;"></i>
                    </a>
                    <a href="{{ route('admin.sungai.create') }}" class="btn btn-light border text-start py-3 px-3 rounded-3 d-flex justify-content-between align-items-center">
                        <span><i class="fa-solid fa-plus-circle me-2" style="color: #00685F;"></i> Tambah Data Laporan Sungai</span>
                        <i class="fa-solid fa-chevron-right text-muted" style="font-size: 12px;"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>