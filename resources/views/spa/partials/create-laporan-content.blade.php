<div class="container py-5 d-flex justify-content-center">
    <div class="w-100 bg-white rounded-4 shadow-sm" style="max-width: 650px; padding: 40px 30px;">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0" style="color: #00685F;">Form Laporan Sungai</h3>
            <a href="{{ route('sungai.map') }}"
               hx-get="{{ route('sungai.map') }}"
               hx-target="#spa-content"
               hx-push-url="true"
               class="btn btn-sm btn-outline-secondary">
                ← Kembali ke Peta
            </a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST"
              action="{{ route('sungai.laporan.store', $sungaiId) }}"
              hx-post="{{ route('sungai.laporan.store', $sungaiId) }}"
              hx-target="#spa-content"
              hx-push-url="{{ route('sungai.laporan') }}">
            @csrf

            <div class="mb-4 pb-2">
                <label class="form-label text-muted small fw-bold">Nama Sungai</label>
                <input type="text" class="form-control border-0 border-bottom rounded-0 shadow-none px-0"
                    name="nama_sungai" placeholder="Nama Sungai"
                    style="color: #1a202c; border-bottom: 1.5px solid #9ca3af !important; font-size: 15px; background-color: transparent;"
                    readonly value="{{ $sungai['nama_sungai'] ?? 'Aliran Sungai #' . $sungaiId }}">
            </div>

            <div class="mb-4 pb-2">
                <label class="form-label text-muted small fw-bold">Wilayah / Alamat</label>
                <input type="text" class="form-control border-0 border-bottom rounded-0 shadow-none px-0"
                    name="alamat" placeholder="Alamat"
                    style="color: #1a202c; border-bottom: 1.5px solid #9ca3af !important; font-size: 15px; background-color: transparent;"
                    readonly value="{{ $sungai['alamat'] ?? 'Wilayah tidak diketahui' }}">
            </div>

            <div class="mb-4 pb-2">
                <label class="form-label text-muted small fw-bold">Kondisi Sanitasi Sungai</label>
                <select class="form-select border-0 border-bottom rounded-0 shadow-none px-0" name="status"
                    style="color: #1a202c; border-bottom: 1.5px solid #9ca3af !important; font-size: 15px; background-color: transparent;"
                    required>
                    <option value="" disabled selected hidden>Pilih Status Kondisi Sungai...</option>
                    <option value="Bersih">Bersih</option>
                    <option value="Cukup Bersih">Cukup Bersih</option>
                    <option value="Kurang Bersih">Kurang Bersih</option>
                    <option value="Tercemar">Tercemar</option>
                </select>
            </div>

            <button type="submit" class="btn w-100 fw-bold border-0"
                style="background-color: #00685F; color: white; padding: 14px; font-size: 15px; border-radius: 8px; transition: opacity 0.2s;"
                onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
                SUBMIT LAPORAN
            </button>
        </form>
    </div>
</div>