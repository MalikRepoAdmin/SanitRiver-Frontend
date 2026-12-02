<x-layouts.admin title="Edit Data Sungai - SanitRiver">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Edit Data Sungai</h4>
            <p class="text-muted mb-0" style="font-size: 14px;">Perbarui data lokasi, status kebersihan, atau persetujuan laporan.</p>
        </div>
        <a href="{{ route('admin.sungai.index') }}" class="btn btn-light border px-3 py-2 rounded-3" style="font-size: 14px;">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card card-admin p-4 p-md-5" style="max-width: 750px;">
        <form action="#" method="POST" enctype="multipart/form-data">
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

            <div class="row gx-4">
                <div class="col-md-6 mb-4">
                    <label class="form-label fw-semibold" style="font-size: 13px; color: #374151;">Status Kebersihan</label>
                    <div class="d-flex align-items-center input-group-custom">
                        <i class="fa-solid fa-droplet" style="color: #8c94a3; font-size: 17px;"></i>
                        <select class="form-select border-0 shadow-none bg-transparent" name="status" style="font-size: 14px; padding: 12px 10px;" required>
                            <option value="Bersih" selected>Bersih</option>
                            <option value="Cukup Bersih">Cukup Bersih</option>
                            <option value="Kurang Bersih">Kurang Bersih</option>
                            <option value="Tercemar">Tercemar</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <label class="form-label fw-semibold" style="font-size: 13px; color: #374151;">Status Persetujuan</label>
                    <div class="d-flex align-items-center input-group-custom">
                        <i class="fa-solid fa-circle-check" style="color: #8c94a3; font-size: 17px;"></i>
                        <select class="form-select border-0 shadow-none bg-transparent" name="persetujuan" style="font-size: 14px; padding: 12px 10px;" required>
                            <option value="Terverifikasi" selected>Terverifikasi</option>
                            <option value="Menunggu">Menunggu</option>
                            <option value="Ditolak">Ditolak</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold" style="font-size: 13px; color: #374151;">Foto Kondisi Sungai <small class="text-muted fw-normal">(Klik gambar untuk mengganti)</small></label>
                <div class="position-relative w-100 rounded-3" style="height: 220px; border: 1.5px dashed #9ca3af; overflow: hidden; display: flex; align-items: center; justify-content: center; cursor: pointer; background-color: #f9fafb;">
                    <input type="file" name="foto_sungai" class="position-absolute w-100 h-100" style="opacity: 0; cursor: pointer; z-index: 3;" accept="image/*" onchange="previewImage(event, 'previewEdit')">
                    <img id="previewEdit" src="{{ asset('images/laporan-1.jpg') }}" alt="Preview" class="position-absolute w-100 h-100" style="object-fit: cover; z-index: 2;">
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

    <script>
        function previewImage(event, targetId) {
            const img = document.getElementById(targetId);
            if (event.target.files && event.target.files[0]) {
                img.src = URL.createObjectURL(event.target.files[0]);
            }
        }
    </script>
</x-layouts.admin>