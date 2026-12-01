window.initSungaiMap = function () {
    const mapElement = document.getElementById('map');
    if (!mapElement || mapElement.dataset.initialized === 'true') return;
    mapElement.dataset.initialized = 'true';

    const apiUrl = mapElement.getAttribute('data-api-url');

    // Inisialisasi peta awal (Fokus area tengah Indonesia)
    const map = L.map('map').setView([-2.5489, 118.0149], 5);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    const sungaiLayer = L.geoJSON(null, {
        pointToLayer: function (feature, latlng) {
            const hasName = Boolean(feature.properties.nama);
            return L.circleMarker(latlng, {
                radius: hasName ? 7 : 4,
                opacity: 1,
                fillOpacity: hasName ? 0.9 : 0.4
            });
        },
        onEachFeature: function (feature, layer) {
            if (feature.properties) {
                const id = feature.properties.id;
                const nama = feature.properties.nama || 'Aliran tidak Bernama';
                const alamat = feature.properties.alamat || 'Tidak ada info wilayah';
                const status = feature.properties.status || 'Belum Terlapor';
                const tipe = feature.properties.tipe || 'river';

                const htmlPopup = `
                    <div class="custom-popup">
                        <h3>💧 Detail Aliran Sungai</h3>
                        <p><b>Nama:</b> ${nama}</p>
                        <p><b>Kategori:</b> ${tipe.toUpperCase()}</p>
                        <p><b>Wilayah:</b> ${alamat}</p>
                        <p><b>Status:</b> ${status}</p>
                        <hr style="margin: 8px 0; border: 0; border-top: 1px solid #ddd;">
                    </div>
                `;
                layer.bindPopup(htmlPopup);

                layer.on('click', function () {
                    const elNama = document.getElementById('sungai-nama');
                    const elTipe = document.getElementById('sungai-tipe');
                    const elAlamat = document.getElementById('sungai-alamat');
                    const elStatus = document.getElementById('sungai-status');

                    if (elNama) elNama.textContent = nama;
                    if (elTipe) elTipe.textContent = tipe.toUpperCase();
                    if (elAlamat) elAlamat.textContent = alamat;
                    if (elStatus) elStatus.textContent = status;

                    const btnLapor = document.getElementById('tombol-lapor');
                    if (btnLapor) {
                        if (!btnLapor.dataset.urlTemplate) {
                            btnLapor.dataset.urlTemplate = btnLapor.getAttribute('href');
                        }

                        const baseUrl = btnLapor.dataset.urlTemplate.replace('__ID__', id);
                        const params = new URLSearchParams({
                            nama: nama,
                            alamat: alamat
                        });
                        const urlBaru = `${baseUrl}?${params.toString()}`;

                        btnLapor.setAttribute('href', urlBaru);
                        btnLapor.setAttribute('hx-get', urlBaru);

                        // Wajib dipanggil agar HTMX membaca ulang perubahan atribut hx-get
                        if (typeof htmx !== 'undefined') {
                            htmx.process(btnLapor);
                        }
                    }
                });
            }
        }
    }).addTo(map);

    function loadDataSungai() {
        const bounds = map.getBounds();
        const zoom = map.getZoom();
        const sw = bounds.getSouthWest();
        const ne = bounds.getNorthEast();

        const urlWithParams = `${apiUrl}?swLat=${sw.lat}&swLng=${sw.lng}&neLat=${ne.lat}&neLng=${ne.lng}&zoom=${zoom}`;
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        fetch(urlWithParams, {
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
        })
            .then(response => response.json())
            .then(data => {
                sungaiLayer.clearLayers();
                sungaiLayer.addData(data);
            })
            .catch(error => console.error('Gagal memuat data spasial sungai:', error));
    }

    map.on('moveend', loadDataSungai);
    setTimeout(() => map.invalidateSize(), 150);
    loadDataSungai();
};

document.addEventListener('DOMContentLoaded', window.initSungaiMap);
document.addEventListener('htmx:afterSettle', window.initSungaiMap);