<x-layouts.admin title="Kelola Data Sungai - SanitRiver">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Kelola Data Sungai</h4>
            <p class="text-muted mb-0" style="font-size: 14px;">Manajemen data pantauan sungai, status kebersihan, dan verifikasi laporan.</p>
        </div>
        <a href="{{ route('admin.sungai.create') }}" class="btn btn-sanit px-4 py-2">
            <i class="fa-solid fa-plus me-2"></i> Tambah Data Sungai
        </a>
    </div>

    <div class="card card-admin p-4">
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="d-flex align-items-center input-group-custom">
                    <i class="fa-solid fa-magnifying-glass text-muted"></i>
                    <input type="text" class="form-control border-0 shadow-none bg-transparent" placeholder="Cari nama sungai atau lokasi..." style="font-size: 14px;">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select border-0 shadow-none" style="background-color: #f3f5f9; border-radius: 10px; font-size: 14px; padding: 10px 14px;">
                    <option value="">Semua Status</option>
                    <option value="Bersih">Bersih</option>
                    <option value="Cukup Bersih">Cukup Bersih</option>
                    <option value="Kurang Bersih">Kurang Bersih</option>
                    <option value="Tercemar">Tercemar</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr style="font-size: 13px; color: #4b5563;">
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Sungai</th>
                        <th>Alamat / Lokasi</th>
                        <th>Status Kebersihan</th>
                        <th>Persetujuan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody style="font-size: 14px;">
                    <tr>
                        <td>1</td>
                        <td>
                            <img src="{{ asset('images/laporan-1.jpg') }}" alt="Sungai Citarum" style="width: 64px; height: 44px; object-fit: cover; border-radius: 8px;">
                        </td>
                        <td class="fw-semibold">DAS Citarum Sektor 1</td>
                        <td>Kab. Bandung</td>
                        <td>
                            <span class="badge rounded-pill px-3 py-2" style="background-color: #d1fae5; color: #047857;">Bersih</span>
                        </td>
                        <td>
                            <span class="badge rounded-pill px-3 py-2" style="background-color: #dbeafe; color: #1e40af;">Terverifikasi</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.sungai.edit', 1) }}" class="btn btn-sm btn-light border me-1" title="Edit Data">
                                <i class="fa-solid fa-pen-to-square text-primary"></i>
                            </a>
                            <form action="#" method="POST" class="d-inline" onsubmit="return confirm('Hapus data sungai ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light border" title="Hapus Data">
                                    <i class="fa-solid fa-trash text-danger"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>
                            <img src="{{ asset('images/laporan-2.jpg') }}" alt="Kali Mas" style="width: 64px; height: 44px; object-fit: cover; border-radius: 8px;">
                        </td>
                        <td class="fw-semibold">DAS Kali Mas Wonokromo</td>
                        <td>Kota Surabaya</td>
                        <td>
                            <span class="badge rounded-pill px-3 py-2" style="background-color: #ffedd5; color: #c2410c;">Cukup Bersih</span>
                        </td>
                        <td>
                            <span class="badge rounded-pill px-3 py-2" style="background-color: #dbeafe; color: #1e40af;">Terverifikasi</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.sungai.edit', 2) }}" class="btn btn-sm btn-light border me-1" title="Edit Data">
                                <i class="fa-solid fa-pen-to-square text-primary"></i>
                            </a>
                            <form action="#" method="POST" class="d-inline" onsubmit="return confirm('Hapus data sungai ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light border" title="Hapus Data">
                                    <i class="fa-solid fa-trash text-danger"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>
                            <img src="{{ asset('images/laporan-3.jpg') }}" alt="Kali Bekasi" style="width: 64px; height: 44px; object-fit: cover; border-radius: 8px;">
                        </td>
                        <td class="fw-semibold">DAS Kali Bekasi Hulu</td>
                        <td>Bekasi Timur</td>
                        <td>
                            <span class="badge rounded-pill px-3 py-2" style="background-color: #ffe4e6; color: #be123c;">Tercemar</span>
                        </td>
                        <td>
                            <span class="badge rounded-pill px-3 py-2" style="background-color: #fef3c7; color: #b45309;">Menunggu</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.sungai.edit', 3) }}" class="btn btn-sm btn-light border me-1" title="Edit Data">
                                <i class="fa-solid fa-pen-to-square text-primary"></i>
                            </a>
                            <form action="#" method="POST" class="d-inline" onsubmit="return confirm('Hapus data sungai ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light border" title="Hapus Data">
                                    <i class="fa-solid fa-trash text-danger"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.admin>