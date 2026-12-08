<x-layouts.admin title="Edit Data Sungai - SanitRiver">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Edit Data Sungai</h4>
            <p class="text-muted mb-0" style="font-size: 14px;">Perbarui data nama dan lokasi sungai.</p>
        </div>
        <a href="{{ route('admin.sungai.index') }}" class="btn btn-light border px-3 py-2 rounded-3" style="font-size: 14px;">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card card-admin p-4 p-md-5" style="max-width: 750px;">
        <form action="#" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label fw-semibold" style="font-size: 13px; color: #374151;">Nama Sungai</label>
                <div class="d-flex align-items-center input-group-custom">
                    <i class="fa-solid fa-water" style="color: #8c94a3; font-size: 17px;"></i>
                    <input type="text" class="form-control border-0 shadow-none bg-transparent" name="nama_sungai" value="DAS Citarum Sektor 1" style="font-size: 14px; padding: 12px 10px;" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold" style="font-size: 13px; color: #374151;">Alamat / Lokasi</label>
                <div class="d-flex align-items-center input-group-custom">
                    <i class="fa-solid fa-location-dot" style="color: #8c94a3; font-size: 17px;"></i>
                    <input type="text" class="form-control border-0 shadow-none bg-transparent" name="alamat" value="Kab. Bandung" style="font-size: 14px; padding: 12px 10px;" required>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('admin.sungai.index') }}" class="btn btn-light border px-4 py-2 rounded-3">Batal</a>
                <button type="submit" class="btn btn-sanit px-4 py-2">
                    <i class="fa-solid fa-floppy-disk me-2"></i> Perbarui Data
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>