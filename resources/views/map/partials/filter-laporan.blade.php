<div class="filter-bar">
    <link rel="stylesheet" href="{{ asset('css/map-style.css') }}">

    {{-- Search Live via HTMX --}}
    <div class="filter-search">
        <svg class="icon-search" xmlns="http://www.w3.org/2000/svg" width="18" height="18"
             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
        <input type="search"
               name="search"
               value="{{ request('search') }}"
               placeholder="Cari nama atau lokasi sungai..."
               hx-get="{{ route('sungai.laporan') }}"
               hx-trigger="input changed delay:400ms, search"
               hx-target="#laporan-grid-container"
               hx-select="#laporan-grid-container"
               hx-swap="outerHTML"
               hx-push-url="true">
    </div>
</div>
