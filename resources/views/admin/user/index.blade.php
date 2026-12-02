<x-layouts.admin title="Kelola User - SanitRiver">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Kelola Data User</h4>
            <p class="text-muted mb-0" style="font-size: 14px;">Daftar akun pengguna dan administrator yang terdaftar di sistem.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-sanit px-4 py-2">
            <i class="fa-solid fa-user-plus me-2"></i> Tambah User
        </a>
    </div>

    <div class="card card-admin p-4">
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="d-flex align-items-center input-group-custom">
                    <i class="fa-solid fa-magnifying-glass text-muted"></i>
                    <input type="text" class="form-control border-0 shadow-none bg-transparent" placeholder="Cari nama, username, atau email..." style="font-size: 14px;">
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr style="font-size: 13px; color: #4b5563;">
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Domisili</th>
                        <th>Role</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody style="font-size: 14px;">
                    <tr>
                        <td>1</td>
                        <td class="fw-semibold">Angelis Nasta Nadia</td>
                        <td>@angelisnasta</td>
                        <td>angelis@sanitriver.id</td>
                        <td>Madiun, Jawa Timur</td>
                        <td>
                            <span class="badge rounded-pill px-3 py-2" style="background-color: #d0efeb; color: #00685F;">Admin</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.users.edit', 1) }}" class="btn btn-sm btn-light border me-1" title="Edit User">
                                <i class="fa-solid fa-pen-to-square text-primary"></i>
                            </a>
                            <form action="#" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light border" title="Hapus User">
                                    <i class="fa-solid fa-trash text-danger"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td class="fw-semibold">Budi Santoso</td>
                        <td>@budisantoso</td>
                        <td>budi.warga@email.com</td>
                        <td>Kab. Bandung</td>
                        <td>
                            <span class="badge rounded-pill px-3 py-2" style="background-color: #f3f4f6; color: #374151;">User</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.users.edit', 2) }}" class="btn btn-sm btn-light border me-1" title="Edit User">
                                <i class="fa-solid fa-pen-to-square text-primary"></i>
                            </a>
                            <form action="#" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light border" title="Hapus User">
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