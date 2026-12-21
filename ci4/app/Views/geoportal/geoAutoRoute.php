<?= $this->extend('layouts/adminLayout') ?>
<?= $this->section('header-leaflet') ?>
    <?= $this->include('partials/header-leaflet') ?>
    <!--
        Leaflet Routing Machine (LRM) TIDAK dipakai: plugin itu butuh global L dan L.Class.extend()
        yang sudah dihapus di Leaflet 2.0. Sebagai gantinya halaman ini memanggil langsung
        server demo OSRM (router.project-osrm.org), yaitu backend default yang dipakai LRM.
    -->
    <style>
        #route-steps { max-height: 260px; overflow-y: auto; }
        #route-steps li { padding: 4px 0; border-bottom: 1px solid #eee; }
        .route-label { font-weight: 600; }
    </style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <main>
        <div class="container-fluid px-4">
            <h1>Geo Auto Route</h1>
            <div class="row mb-4">
                <h3>Start</h3>
                <div class="form-group col-sm-6 col-lg-6">
                    <label for="start-lat">Latitude</label>
                    <input type="text" id="start-lat" class="form-control" readonly placeholder="Klik peta untuk menaruh Start">
                </div>
                <div class="form-group col-sm-6 col-lg-6 mb-4">
                    <label for="start-lng">Longitude</label>
                    <input type="text" id="start-lng" class="form-control" readonly>
                </div>

                <h3>Finish</h3>
                <div class="form-group col-sm-6 col-lg-6">
                    <label for="finish-lat">Latitude</label>
                    <input type="text" id="finish-lat" class="form-control" readonly placeholder="Klik peta lagi untuk menaruh Finish">
                </div>
                <div class="form-group col-sm-6 col-lg-6 mb-4">
                    <label for="finish-lng">Longitude</label>
                    <input type="text" id="finish-lng" class="form-control" readonly>
                </div>

                <div class="row gap-1 ps-4 pe-0 col-lg-12">
                    <button class="btn btn-primary col" onclick="handleLocation()">Lokasi user sebagai Start</button>
                    <button class="btn btn-danger col" onclick="resetMarkers()">Reset marker</button>
                </div>
            </div>

            <div id="route-info" class="alert alert-light py-2 mb-2">Klik peta untuk menaruh marker <b>Start</b>.</div>
            <div id="map" style="height: 400px"></div>

            <div id="route-panel" class="card mt-3 d-none">
                <div class="card-header" id="route-summary"></div>
                <ol id="route-steps" class="card-body mb-0 ps-5"></ol>
            </div>
        </div>
    </main>
    <script type="module">
        import {LeafletMap, TileLayer, Marker, Polyline, FeatureGroup, Popup, Icon} from 'leaflet';

        // const OSRM_URL = 'https://router.project-osrm.org/route/v1/driving';
        const OSRM_URL = 'http://localhost:5000/route/v1/driving';

        const basemaps = {
            openstreet: {
                url: 'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
                attribution: '&copy; OpenStreetMap contributors'
            }
        }

        const map = new LeafletMap('map').setView([-6.183, 106.833], 8);

        new TileLayer(basemaps.openstreet.url, {
            minZoom: 4,
            maxZoom: 19,
            attribution: basemaps.openstreet.attribution + ' | Routing &copy; <a href="https://project-osrm.org">OSRM</a>'
        }).addTo(map);

        // ================== STATE ==================
        const points = {
            start:  { marker: null, label: 'Start',  latInput: document.querySelector('#start-lat'),  lngInput: document.querySelector('#start-lng') },
            finish: { marker: null, label: 'Finish', latInput: document.querySelector('#finish-lat'), lngInput: document.querySelector('#finish-lng') }
        };

        let routeLine = null;
        let routeAbort = null;

        const infoBox = document.querySelector('#route-info');
        const routePanel = document.querySelector('#route-panel');
        const routeSummary = document.querySelector('#route-summary');
        const routeSteps = document.querySelector('#route-steps');

        // ================== HELPER ==================
        function showInfo(html, variant = 'light') {
            infoBox.className = `alert alert-${variant} py-2 mb-2`;
            infoBox.innerHTML = html;
        }

        function formatDistance(m) {
            return m >= 1000 ? `${(m / 1000).toFixed(1)} km` : `${Math.round(m)} m`;
        }

        function formatDuration(s) {
            const h = Math.floor(s / 3600);
            const min = Math.round((s % 3600) / 60);
            return h > 0 ? `${h} jam ${min} menit` : `${min} menit`;
        }

        function popupContent(key) {
            const { lat, lng } = points[key].marker.getLatLng();
            return `<span class="route-label">${points[key].label}</span><br>${lat.toFixed(6)}, ${lng.toFixed(6)}`;
        }

        function syncInputs(key) {
            const p = points[key];
            if (p.marker) {
                const { lat, lng } = p.marker.getLatLng();
                p.latInput.value = lat;
                p.lngInput.value = lng;
                p.marker.setPopupContent(popupContent(key));
            } else {
                p.latInput.value = '';
                p.lngInput.value = '';
            }
        }

        // ================== MARKER ==================
        function setPoint(key, latlng) {
            const p = points[key];

            if (!p.marker) {
                p.marker = new Marker(latlng, { draggable: true });

                // Label permanen supaya Start / Finish mudah dibedakan
                p.marker.bindTooltip(p.label, { permanent: true, direction: 'top', offset: [0, -40] });
                // Klik marker -> popup berisi koordinat
                p.marker.bindPopup('');

                p.marker.on('dragend', () => {
                    syncInputs(key);
                    calculateRoute();
                });

                p.marker.addTo(map);
            } else {
                p.marker.setLatLng(latlng);
            }

            syncInputs(key);
            calculateRoute();
        }

        function updateHint() {
            if (!points.start.marker) {
                showInfo('Klik peta untuk menaruh marker <b>Start</b>.');
            } else if (!points.finish.marker) {
                showInfo('Klik peta untuk menaruh marker <b>Finish</b>.');
            }
        }

        map.on('click', (e) => {
            if (!points.start.marker) {
                setPoint('start', e.latlng);
            } else if (!points.finish.marker) {
                setPoint('finish', e.latlng);
            } else {
                showInfo('Start dan Finish sudah ada. Geser (drag) marker untuk mengubah rute, atau klik <b>Reset marker</b>.', 'warning');
            }
            updateHint();
        });

        // ================== ROUTING (OSRM demo server) ==================
        function clearRoute() {
            if (routeAbort) {
                routeAbort.abort();
                routeAbort = null;
            }
            if (routeLine) {
                routeLine.remove();
                routeLine = null;
            }
            routePanel.classList.add('d-none');
            routeSteps.innerHTML = '';
        }

        const maneuverText = {
            depart: 'Berangkat',
            arrive: 'Tiba di tujuan',
            turn: 'Belok',
            'new name': 'Lanjut',
            continue: 'Lanjut',
            merge: 'Bergabung',
            'on ramp': 'Masuk jalur',
            'off ramp': 'Keluar jalur',
            fork: 'Ambil percabangan',
            'end of road': 'Di ujung jalan belok',
            roundabout: 'Masuk bundaran',
            rotary: 'Masuk bundaran',
            'roundabout turn': 'Di bundaran belok',
            notification: 'Lanjut'
        };

        const modifierText = {
            left: 'kiri',
            right: 'kanan',
            'slight left': 'sedikit ke kiri',
            'slight right': 'sedikit ke kanan',
            'sharp left': 'tajam ke kiri',
            'sharp right': 'tajam ke kanan',
            straight: 'lurus',
            uturn: 'putar balik'
        };

        function stepText(step) {
            const { type, modifier, exit } = step.maneuver;
            let text = maneuverText[type] || 'Lanjut';
            if (modifier && type !== 'depart' && type !== 'arrive') text += ` ${modifierText[modifier] || modifier}`;
            if ((type === 'roundabout' || type === 'rotary') && exit) text += `, ambil keluar ke-${exit}`;
            if (step.name) text += ` ke <b>${step.name}</b>`;
            return text;
        }

        async function calculateRoute() {
            const s = points.start.marker?.getLatLng();
            const f = points.finish.marker?.getLatLng();

            clearRoute();
            if (!s || !f) return;

            routeAbort = new AbortController();
            showInfo('Menghitung rute...', 'secondary');

            const url = `${OSRM_URL}/${s.lng},${s.lat};${f.lng},${f.lat}?overview=full&geometries=geojson&steps=true`;

            try {
                const res = await fetch(url, { signal: routeAbort.signal });
                const data = await res.json();

                if (!res.ok || data.code !== 'Ok' || !data.routes?.length) {
                    throw new Error(data.message || `Rute tidak ditemukan (${data.code || res.status})`);
                }

                const route = data.routes[0];
                // GeoJSON memakai [lng, lat] -> Leaflet butuh [lat, lng]
                const latlngs = route.geometry.coordinates.map(([lng, lat]) => [lat, lng]);

                routeLine = new Polyline(latlngs, { color: '#0d6efd', weight: 6, opacity: 0.8 }).addTo(map);
                map.fitBounds(routeLine.getBounds(), { padding: [40, 40] });

                const summary = `Jarak <b>${formatDistance(route.distance)}</b> · Estimasi <b>${formatDuration(route.duration)}</b>`;
                showInfo(summary, 'success');
                routeSummary.innerHTML = summary;

                routeSteps.innerHTML = route.legs[0].steps
                    .map(step => `<li>${stepText(step)}${step.distance > 0 ? ` <small class="text-muted">(${formatDistance(step.distance)})</small>` : ''}</li>`)
                    .join('');
                routePanel.classList.remove('d-none');
            } catch (err) {
                if (err.name === 'AbortError') return; // request lama dibatalkan karena marker digeser lagi
                showInfo(`Gagal menghitung rute: ${err.message}`, 'danger');
            } finally {
                routeAbort = null;
            }
        }

        // ================== TOMBOL ==================
        window.resetMarkers = function () {
            clearRoute();
            for (const key of Object.keys(points)) {
                if (points[key].marker) {
                    points[key].marker.remove();
                    points[key].marker = null;
                }
                syncInputs(key);
            }
            showInfo('Marker direset. Klik peta untuk menaruh marker <b>Start</b>.');
        }

        let locating = false;

        window.handleLocation = function () {
            if (!navigator.geolocation) {
                showInfo('Browser tidak mendukung geolocation.', 'danger');
                return;
            }
            if (!window.isSecureContext) {
                showInfo('Geolocation hanya jalan di HTTPS atau localhost.', 'danger');
                return;
            }
            if (locating) return;
            locating = true;
            showInfo('Mencari lokasi user...', 'secondary');

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    locating = false;
                    const { latitude, longitude } = position.coords;
                    setPoint('start', [latitude, longitude]);

                    // Kalau finish belum ada, langsung zoom ke lokasi user
                    if (!points.finish.marker) {
                        map.flyTo([latitude, longitude], Math.max(map.getZoom(), 16), { duration: 1.5 });
                        showInfo('Start diisi lokasi user. Klik peta untuk menaruh marker <b>Finish</b>.', 'success');
                    }
                },
                (err) => {
                    locating = false;
                    const pesan = {
                        1: 'izin lokasi ditolak, aktifkan di pengaturan browser',
                        2: 'posisi tidak tersedia',
                        3: 'waktu habis, coba lagi'
                    }[err.code] || err.message;
                    showInfo(`Gagal mendapatkan lokasi: ${pesan}.`, 'danger');
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
            );
        }
    </script>
<?= $this->endSection() ?>