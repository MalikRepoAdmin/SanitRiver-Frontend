<x-layouts.admin title="Kelola User - SanitRiver">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Kelola Data User</h4>
            <p class="text-muted mb-0" style="font-size: 14px;">Daftar akun pengguna yang terdaftar di sistem SanitRiver.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-sanit px-4 py-2">
            <i class="fa-solid fa-user-plus me-2"></i> Tambah User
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
        <form action="{{ route('admin.users.index') }}" method="GET" class="row mb-4">
            <div class="col-md-5 d-flex gap-2">
                <div class="d-flex align-items-center input-group-custom flex-grow-1">
                    <i class="fa-solid fa-magnifying-glass text-muted"></i>
                    <input type="search"
                        name="search"
                        value="{{ $search ?? '' }}"
                        class="form-control border-0 shadow-none bg-transparent"
                        placeholder="Cari nama, username, email, atau domisili..."
                        style="font-size: 14px;"
                        hx-get="{{ route('admin.users.index') }}"
                        hx-trigger="input changed delay:400ms, search"
                        hx-target="#user-table-container"
                        hx-select="#user-table-container"
                        hx-swap="outerHTML"
                        hx-push-url="true">
                </div>
                <!-- <button type="submit" class="btn btn-light border px-3">Cari</button>
                @if (!empty($search))
                <a href="{{ route('admin.users.index') }}" class="btn btn-light border px-3">Reset</a>
                @endif -->
            </div>
        </form>

        <div id="user-table-container">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr style="font-size: 13px; color: #4b5563;">
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Domisili</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody style="font-size: 14px;">
                        @forelse ($users as $index => $user)
                        @php
                        $userId = $user['user_id'] ?? $user['id'];
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $user['nama_lengkap'] ?? $user['name'] ?? '-' }}</td>
                            <td>{{ !empty($user['username']) ? ltrim($user['username'], ) : '-' }}</td>
                            <td>{{ $user['email'] ?? '-' }}</td>
                            <td>{{ $user['domisili'] ?? '-' }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.users.edit', $userId) }}" class="btn btn-sm btn-light border me-1" title="Edit User">
                                    <i class="fa-solid fa-pen-to-square text-primary"></i>
                                </a>
                                <form action="{{ route('admin.users.destroy', $userId) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border" title="Hapus User">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada data user yang ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.admin>