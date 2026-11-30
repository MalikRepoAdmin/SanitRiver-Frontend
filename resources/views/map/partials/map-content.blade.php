<link rel="stylesheet" href="{{ asset('css/map-style.css') }}">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<div class="map-page">
    <div class="map-container">
        {{-- SIDEBAR INFO SUNGAI --}}
        @include('map.partials.sidebar-info')

        {{-- PETA --}}
        <div class="map-area">
            <div id="map" data-api-url="{{ route('proxy.sungai.bbox') }}"></div>
        </div>
    </div>
</div>

<script>
    (function loadLeafletAndInit() {
        function runMap() {
            if (typeof window.initSungaiMap === 'function') {
                window.initSungaiMap();
            } else {
                const mapScript = document.createElement('script');
                mapScript.src = "{{ asset('js/sungai-map.js') }}";
                mapScript.onload = () => window.initSungaiMap && window.initSungaiMap();
                document.body.appendChild(mapScript);
            }
        }

        if (typeof L !== 'undefined') {
            runMap();
        } else {
            const leafletScript = document.createElement('script');
            leafletScript.src = "https://unpkg.com/leaflet@1.9.4/dist/leaflet.js";
            leafletScript.onload = runMap;
            document.body.appendChild(leafletScript);
        }
    })();
</script>