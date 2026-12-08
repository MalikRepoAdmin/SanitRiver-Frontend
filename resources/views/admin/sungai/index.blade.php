<x-layouts.admin title="Kelola Data Sungai - SanitRiver">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Kelola Data Sungai</h4>
            <p class="text-muted mb-0" style="font-size: 14px;">Manajemen data titik dan lokasi sungai yang terdaftar di SanitRiver.</p>
        </div>
        <a href="{{ route('admin.sungai.create') }}" class="btn btn-sanit px-4 py-2">
            <i class="fa-solid fa-plus me-2"></i> Tambah Data Sungai
        </a>
    </div>

    @if (session('success'))
    <div class="alert alert-success py-2 small mb-3">
        {{ session('success') }}
    </div>
    @endif

    @if ($errors->any())
    <div class="alert alert-danger py-2 small mb-3">
        {{ $errors->first() }}
    </div>
    @endif

    <div class="card card-admin p-4">
        <form action="{{ route('admin.sungai.index') }}" method="GET" class="row g-2 mb-4">
            <div class="col-md-5 d-flex gap-2">
                <div class="d-flex align-items-center input-group-custom flex-grow-1">
                    <i class="fa-solid fa-magnifying-glass text-muted"></i>
                    <input type="search"
                        name="search"
                        value="{{ $search ?? '' }}"
                        class="form-control border-0 shadow-none bg-transparent"
                        placeholder="Cari nama sungai atau lokasi..."
                        style="font-size: 14px;"
                        hx-get="{{ route('admin.sungai.index') }}"
                        hx-trigger="input changed delay:400ms, search"
                        hx-target="#sungai-table-container"
                        hx-select="#sungai-table-container"
                        hx-swap="outerHTML"
                        hx-push-url="true">
                </div>
                <!-- <button type="submit" class="btn btn-light border px-3">Cari</button>
                @if (!empty($search))
                <a href="{{ route('admin.sungai.index') }}" class="btn btn-light border px-3">Reset</a>
                @endif -->
            </div>
        </form>

        <div id="sungai-table-container" hx-boost="true">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr style="font-size: 13px; color: #4b5563;">
                            <th style="width: 70px;">No</th>
                            <th>Nama Sungai</th>
                            <th>Alamat / Lokasi</th>
                            <th class="text-end" style="width: 130px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody style="font-size: 14px;">
                        @forelse ($sungais as $index => $sungai)
                        @php
                        $sungaiId = $sungai['sungai_id'] ?? $sungai['id'];
                        $nomor = ($sungais->currentPage() - 1) * $sungais->perPage() + $index + 1;
                        @endphp
                        <tr>
                            <td>{{ $nomor }}</td>
                            <td class="fw-semibold">{{ $sungai['nama_sungai'] ?? '-' }}</td>
                            <td>{{ $sungai['alamat'] ?? $sungai['lokasi'] ?? '-' }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.sungai.edit', $sungaiId) }}" class="btn btn-sm btn-light border me-1" title="Edit Data">
                                    <i class="fa-solid fa-pen-to-square text-primary"></i>
                                </a>
                                <form action="{{ route('admin.sungai.destroy', $sungaiId) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data sungai ini?')" hx-boost="false">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border" title="Hapus Data">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                Belum ada data sungai yang ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if ($sungais->hasPages())
        <div class="mt-4 d-flex justify-content-between align-items-center flex-wrap gap-2" hx-boost="true" hx-target="#sungai-table-container" hx-select="#sungai-table-container" hx-swap="outerHTML">
            <small class="text-muted">
                Menampilkan {{ $sungais->firstItem() }}–{{ $sungais->lastItem() }} dari {{ number_format($sungais->total(), 0, ',', '.') }} data sungai
            </small>
            {{ $sungais->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</x-layouts.admin>