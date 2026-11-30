<div class="laporan-page">
    <link rel="stylesheet" href="{{ asset('css/laporan-style.css') }}">

    {{-- ====== FILTER & SEARCH ====== --}}
    @includeIf('map.partials.filter-laporan')

    {{-- ====== GRID KARTU LAPORAN ====== --}}
    <div class="laporan-grid" id="laporan-grid-container">
        @forelse ($laporansungais as $laporan)
            @php
                $sungai = $laporan['sungai'] ?? [];
                $user = $laporan['user'] ?? [];
                $status = $laporan['status'] ?? 'Belum Terlapor';
                $statusKey = strtolower($status);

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

                    {{-- Footer: User + Tanggal --}}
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