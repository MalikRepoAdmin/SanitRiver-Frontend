<x-layouts.admin title="Tambah User - SanitRiver">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Tambah User Baru</h4>
            <p class="text-muted mb-0" style="font-size: 14px;">Buat akun pengguna baru secara manual.</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-light border px-3 py-2 rounded-3" style="font-size: 14px;">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card card-admin p-4 p-md-5" style="max-width: 850px;">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="row gx-4">
                {{-- Kolom Kiri --}}
                <div class="col-md-6">
                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size: 13px; color: #374151;">Nama Lengkap</label>
                        <div class="d-flex align-items-center input-group-custom">
                            <i class="fa-regular fa-id-badge" style="color: #8c94a3; font-size: 17px;"></i>
                            <input type="text" class="form-control border-0 shadow-none bg-transparent" name="nama_lengkap" value="{{ old('nama_lengkap') }}" placeholder="Masukkan nama lengkap" style="font-size: 14px; padding: 12px 10px;" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size: 13px; color: #374151;">Username</label>
                        <div class="d-flex align-items-center input-group-custom">
                            <i class="fa-regular fa-user" style="color: #8c94a3; font-size: 17px;"></i>
                            <input type="text" class="form-control border-0 shadow-none bg-transparent" name="username" value="{{ old('username') }}" placeholder="Username pengguna" style="font-size: 14px; padding: 12px 10px;" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size: 13px; color: #374151;">Email</label>
                        <div class="d-flex align-items-center input-group-custom">
                            <i class="fa-regular fa-envelope" style="color: #8c94a3; font-size: 17px;"></i>
                            <input type="email" class="form-control border-0 shadow-none bg-transparent" name="email" value="{{ old('email') }}" placeholder="email@domain.com" style="font-size: 14px; padding: 12px 10px;" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size: 13px; color: #374151;">Kata Sandi</label>
                        <div class="d-flex align-items-center input-group-custom">
                            <i class="fa-solid fa-lock" style="color: #8c94a3; font-size: 17px;"></i>
                            <input type="password" class="form-control border-0 shadow-none bg-transparent" name="password" placeholder="••••••••" style="font-size: 14px; padding: 12px 10px;" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size: 13px; color: #374151;">Konfirmasi Kata Sandi</label>
                        <div class="d-flex align-items-center input-group-custom">
                            <i class="fa-solid fa-lock" style="color: #8c94a3; font-size: 17px;"></i>
                            <input type="password" class="form-control border-0 shadow-none bg-transparent" name="password_confirmation" placeholder="Ulangi kata sandi" style="font-size: 14px; padding: 12px 10px;" required>
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan --}}
                <div class="col-md-6">
                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size: 13px; color: #374151;">Tanggal Lahir</label>
                        <div class="d-flex align-items-center input-group-custom">
                            <i class="fa-regular fa-calendar" style="color: #8c94a3; font-size: 17px;"></i>
                            <input type="date" class="form-control border-0 shadow-none bg-transparent" name="tgl_lahir" value="{{ old('tgl_lahir') }}" style="font-size: 14px; padding: 12px 10px;" required>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size: 13px; color: #374151;">Pekerjaan</label>
                        <div class="d-flex align-items-center input-group-custom">
                            <i class="fa-solid fa-briefcase" style="color: #8c94a3; font-size: 17px;"></i>
                            <input type="text" class="form-control border-0 shadow-none bg-transparent" name="pekerjaan" value="{{ old('pekerjaan') }}" placeholder="Profesi pengguna" style="font-size: 14px; padding: 12px 10px;">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size: 13px; color: #374151;">Domisili</label>
                        <div class="d-flex align-items-center input-group-custom">
                            <i class="fa-solid fa-location-dot" style="color: #8c94a3; font-size: 17px;"></i>
                            <input type="text" class="form-control border-0 shadow-none bg-transparent" name="domisili" value="{{ old('domisili') }}" placeholder="Domisili saat ini" style="font-size: 14px; padding: 12px 10px;">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size: 13px; color: #374151;">Bio Pengguna</label>
                        <div class="d-flex align-items-start" style="background-color: #f3f5f9; border-radius: 10px; padding: 12px 16px;">
                            <i class="fa-regular fa-address-card mt-1" style="color: #8c94a3; font-size: 17px;"></i>
                            <textarea class="form-control border-0 shadow-none bg-transparent" name="bio" placeholder="Tentang pengguna" rows="4" style="font-size: 14px; padding: 0 10px; resize: none;">{{ old('bio') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-3">
                <a href="{{ route('admin.users.index') }}" class="btn btn-light border px-4 py-2 rounded-3">Batal</a>
                <button type="submit" class="btn btn-sanit px-4 py-2">
                    <i class="fa-solid fa-floppy-disk me-2"></i> Simpan User
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>