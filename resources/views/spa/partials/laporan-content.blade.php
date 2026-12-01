<div class="laporan-page">
    <link rel="stylesheet" href="{{ asset('css/laporan-style.css') }}">

    @if (session('success'))
    <div class="alert alert-success py-2 small mb-3">
        {{ session('success') }}
    </div>
    @endif

    {{-- ====== FILTER & SEARCH ====== --}}
    @includeIf('map.partials.filter-laporan')

    {{-- ====== GRID KARTU LAPORAN ====== --}}
    <div class="laporan-grid" id="laporan-grid-container">
        @php
        $authUser = session('auth_user', []);
        $currentUserId = (int) ($authUser['user_id'] ?? $authUser['id'] ?? 0);
        @endphp

        @forelse ($laporansungais as $laporan)
        @php
        $sungai = $laporan['sungai'] ?? [];
        $user = $laporan['user'] ?? [];
        $status = $laporan['status'] ?? 'Belum Terlapor';
        $statusKey = strtolower($status);
        $laporanId = $laporan['laporansungai_id'] ?? $laporan['id'] ?? null;
        $laporanUserId = (int) ($laporan['user_id'] ?? ($user['id'] ?? $user['user_id'] ?? 0));

        $statusClass = match ($statusKey) {
        'bersih' => 'badge-bersih',
        'cukup bersih' => 'badge-cukup',
        'kurang bersih' => 'badge-kurang',
        'tercemar' => 'badge-tercemar',
        default => 'badge-default',
        };
        $dotClass = match ($statusKey) {
        'bersih' => 'dot-bersih',
        'cukup bersih' => 'dot-cukup',
        'kurang bersih' => 'dot-kurang',
        'tercemar' => 'dot-tercemar',
        default => 'dot-default',
        };
        @endphp

        <article class="laporan-card">
            <div class="laporan-body">

                {{-- Judul + Lokasi --}}
                <h3 class="laporan-title">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                    {{ $sungai['nama_sungai'] ?? 'Sungai Tidak Diketahui' }}
                    @if (!empty($sungai['alamat']))
                    - {{ $sungai['alamat'] }}
                    @endif
                </h3>

                {{-- Badge Status --}}
                <span class="badge {{ $statusClass }}">
                    <span class="dot {{ $dotClass }}"></span>
                    {{ $status }}
                </span>

                {{-- Footer: User + Tanggal + Aksi Update/Hapus --}}
                <div class="laporan-footer">
                    <div class="laporan-user">
                        <div class="user-avatar">
                            {{ strtoupper(substr($user['username'] ?? 'U', 0, 1)) }}
                        </div>
                        <div class="user-info">
                            <span class="user-name">{{ $user['username'] ?? 'Anonim' }}</span>
                            <span class="user-date">
                                {{ isset($laporan['created_at']) ? \Carbon\Carbon::parse($laporan['created_at'])->diffForHumans() : '-' }}
                            </span>
                        </div>
                    </div>

                    @if ($currentUserId > 0 && $currentUserId === $laporanUserId && $laporanId)
                    <div class="laporan-action-group">
                        <select class="laporan-status-select"
                            name="status"
                            hx-patch="{{ route('sungai.laporan.update', $laporanId) }}"
                            hx-headers='{"X-CSRF-TOKEN": "{{ csrf_token() }}"}'
                            hx-target="#spa-content"
                            aria-label="Ubah status laporan">
                            @foreach (['Bersih', 'Cukup Bersih', 'Kurang Bersih', 'Tercemar'] as $opsi)
                            <option value="{{ $opsi }}" {{ $status === $opsi ? 'selected' : '' }}>
                                {{ $opsi }}
                            </option>
                            @endforeach
                        </select>

                        <button type="button"
                            class="laporan-delete-btn"
                            hx-delete="{{ route('sungai.laporan.destroy', $laporanId) }}"
                            hx-headers='{"X-CSRF-TOKEN": "{{ csrf_token() }}"}'
                            hx-confirm="Apakah Anda yakin ingin menghapus laporan ini?"
                            hx-target="#spa-content">
                            <span class="laporan-delete-icon" aria-hidden="true">🗑</span>
                            <span>Hapus</span>
                        </button>
                    </div>
                    @endif
                </div>

            </div>
        </article>
        @empty
        <div class="laporan-empty">
            <p>Belum ada laporan sungai.</p>
        </div>
        @endforelse
    </div>
</div>