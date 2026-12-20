<?= $this->extend('layouts/adminLayout') ?>
<?= $this->section('header-leaflet') ?>
    <?= $this->include('partials/header-leaflet') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <main>
        <div class="container-fluid px-4">
            <h1>Geolocation</h1>
            <div class="row mb-4">
                    <div class="form-group col-sm-5 col-lg-6">
                        <label for="latitude">Latitude</label>
                        <input type="text" data-marker="0" id="latitude" class="form-control">
                    </div>
                    <div class="form-group col-sm-5 col-lg-6 mb-4">
                        <label for="longitude">Longitude</label>
                        <input type="text" data-marker="1" id="longitude" class="form-control">
                    </div>
                    <div class="row gap-1 ps-4 pe-0 col-lg-12">
                        <button class="btn btn-primary col" onclick="handleLocation()">Dapatkan lokasi user</button>
                        <button id="btn-circle" class="btn btn-outline-secondary col" onclick="showCircle()">Batasi dalam circle</button>
                        <button id="btn-polygon" class="btn btn-outline-warning col" onclick="showPolygon()">Batasi dalam polygon</button>
                    </div>
            </div>
            <div id="boundary-info" class="alert alert-light py-2 mb-2">Batasan: <b>tidak ada</b> (marker bebas di mana saja)</div>
            <div id="map" style="height: 400px"></div>
        </div>
    </main>
    <script type="module">
        import {LeafletMap, TileLayer, Marker, Circle, Polygon, FeatureGroup, Popup, Icon} from 'leaflet';
        // import L from 'leaflet';
        import { point, polygon as turfPolygon } from 'https://esm.sh/@turf/helpers';
        import booleanPointInPolygon from 'https://esm.sh/@turf/boolean-point-in-polygon';

        const basemaps = {
            openstreet: {
                url: 'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
                attribution: '&copy; OpenStreetMap contributors'
            }
        }

        const map = new LeafletMap('map').setView([-6.183, 106.833], 8);

        let currentBaseMap = new TileLayer(
            basemaps.openstreet.url,
            {
                minZoom: 4,
                maxZoom: 19,
                attribution: basemaps.openstreet.attribution
            }
            ).addTo(map)

        class LeafIcon extends Icon {
            constructor(options = {}) {
                super({
                    iconUrl: "/assets/markers/marker-sport.png",
                    iconSize: [30, 48],
                    iconAnchor: [15, 48],
                    ...options
                });
            }
        }

        // ================== DATA BATASAN ==================
        const circleData = {
            latlng: [-6.573830111681669, 106.81099289864048],
            attributes: {
                color: 'red',
                fillColor: '#f03',
                fillOpacity: 0.5,
                radius: 50 // meter
            },
            message: "<b>Lapangan Kresna</b>"
        };

        const polygonData = {
            latlng: [
                [-6.415923, 106.842058],
                [-6.416083, 106.843185],
                [-6.415518, 106.843756],
                [-6.415038, 106.844553],
                [-6.415198, 106.844692],
                [-6.415475, 106.844729],
                [-6.416354, 106.845566],
                [-6.417079, 106.84568],
                [-6.417852, 106.846155],
                [-6.418681, 106.846328],
                [-6.418971, 106.846336],
                [-6.418941, 106.845877],
                [-6.419482, 106.84593],
                [-6.41968, 106.845855],
                [-6.420255, 106.845645],
                [-6.420505, 106.845489],
                [-6.420986, 106.845403],
                [-6.421646, 106.845273],
                [-6.422216, 106.845083],
                [-6.422692, 106.845216],
                [-6.4233, 106.845133],
                [-6.423641, 106.845133],
                [-6.42363, 106.844988],
                [-6.423945, 106.844988],
                [-6.424014, 106.843953],
                [-6.423938, 106.841907],
                [-6.42349, 106.841059],
                [-6.42324, 106.841284],
                [-6.422497, 106.841364],
                [-6.419867, 106.841734],
                [-6.418298, 106.842135],
                [-6.417872, 106.841459],
                [-6.416196, 106.84201]
            ],
            attributes: {
                color: 'blue',
                weight: 2,
                fillColor: 'rgb(75, 32, 231)',
                fillOpacity: 0.5,
            },
            message: "<b>Studio Alam TVRI</b>"
        };

        // GeoJSON untuk turf: urutan [lng, lat] dan ring harus tertutup
        const polygonRing = polygonData.latlng.map(([lat, lng]) => [lng, lat]);
        polygonRing.push(polygonRing[0]);
        const polygonGeo = turfPolygon([polygonRing]);

        // ================== STATE ==================
        let marker = null;
        let lastValidLatLng = null;
        // { type: 'circle' | 'polygon', layer, label, contains(lat, lng) }
        let boundary = null;

        const latInput = document.querySelector("#latitude");
        const lngInput = document.querySelector("#longitude");
        const infoBox = document.querySelector("#boundary-info");
        const btnCircle = document.querySelector("#btn-circle");
        const btnPolygon = document.querySelector("#btn-polygon");

        // ================== HELPER ==================
        function getLatLngValues(latlng) {
            if (Array.isArray(latlng)) return [Number(latlng[0]), Number(latlng[1])];
            return [Number(latlng.lat), Number(latlng.lng)];
        }

        function isAllowed(latlng) {
            if (!boundary) return true;
            const [lat, lng] = getLatLngValues(latlng);
            return boundary.contains(lat, lng);
        }

        function showInfo(html, variant = 'light') {
            infoBox.className = `alert alert-${variant} py-2 mb-2`;
            infoBox.innerHTML = html;
        }

        function showBoundaryStatus() {
            if (boundary) {
                showInfo(`Batasan aktif: <b>${boundary.type}</b> – ${boundary.label}`, 'info');
            } else {
                showInfo('Batasan: <b>tidak ada</b> (marker bebas di mana saja)');
            }
        }

        function warnOutside() {
            showInfo(`Lokasi di luar area <b>${boundary.type}</b> (${boundary.label}). Marker tidak dipindahkan.`, 'danger');
        }

        function updateCoordinate(m) {
            const { lat, lng } = m.getLatLng();
            latInput.value = lat;
            lngInput.value = lng;
        }

        // ================== MARKER ==================
        // Mengembalikan marker jika berhasil, null jika ditolak karena di luar batasan
        function createMarker(latlng, { syncInputs = true } = {}) {
            if (!isAllowed(latlng)) {
                warnOutside();
                return null;
            }

            const [lat, lng] = getLatLngValues(latlng);

            if (!marker) {
                marker = new Marker([lat, lng], { draggable: true });

                marker.on('dragstart', function (e) {
                    const { lat, lng } = e.target.getLatLng();
                    lastValidLatLng = [lat, lng];
                });

                marker.on('dragend', function (e) {
                    const m = e.target;
                    if (!isAllowed(m.getLatLng())) {
                        // Kembalikan ke posisi terakhir yang valid
                        m.setLatLng(lastValidLatLng);
                        warnOutside();
                    } else {
                        showBoundaryStatus();
                    }
                    updateCoordinate(m);
                });

                marker.addTo(map);
            } else {
                marker.setLatLng([lat, lng]);
            }

            lastValidLatLng = [lat, lng];
            if (boundary) showBoundaryStatus();
            if (syncInputs) updateCoordinate(marker);

            return marker;
        }

        function removeMarker() {
            if (marker) {
                marker.remove();
                marker = null;
            }
            lastValidLatLng = null;
            latInput.value = '';
            lngInput.value = '';
        }

        // ================== BATASAN (hanya satu aktif) ==================
        function clearBoundary() {
            if (boundary) {
                boundary.layer.remove();
                boundary = null;
            }
            btnCircle.classList.remove('active');
            btnPolygon.classList.remove('active');
        }

        function activateBoundary(type, layer, label, contains, button) {
            // Klik tombol yang sama lagi = matikan batasan
            if (boundary && boundary.type === type) {
                clearBoundary();
                showBoundaryStatus();
                return;
            }

            clearBoundary();

            layer.addTo(map);
            // layer.bindPopup(label);
            boundary = { type, layer, label, contains };
            button.classList.add('active');

            // Marker yang sudah ada di luar area baru dihapus
            if (marker && !isAllowed(marker.getLatLng())) {
                removeMarker();
                showInfo(`Batasan aktif: <b>${type}</b> – ${label}. Marker sebelumnya di luar area sehingga dihapus, klik di dalam area untuk menaruh marker.`, 'warning');
            } else {
                showBoundaryStatus();
            }

            // Zoom menuju batasan yang baru diaktifkan
            map.flyToBounds(layer.getBounds(), {
                padding: [50, 50],
                duration: 1.5,
                maxZoom: 16
            });
        }

        window.showCircle = function () {
            const circleLayer = new Circle(circleData.latlng, circleData.attributes);
            activateBoundary(
                'circle',
                circleLayer,
                circleData.message,
                (lat, lng) => map.distance(circleLayer.getLatLng(), [lat, lng]) <= circleLayer.getRadius(),
                btnCircle
            );
        }

        window.showPolygon = function () {
            const polygonLayer = new Polygon(polygonData.latlng, polygonData.attributes);
            activateBoundary(
                'polygon',
                polygonLayer,
                polygonData.message,
                (lat, lng) => booleanPointInPolygon(point([lng, lat]), polygonGeo),
                btnPolygon
            );
        }

        // ================== EVENT ==================
        // Input manual lat/lng
        function handleInput() {
            const latStr = latInput.value.trim();
            const lngStr = lngInput.value.trim();
            if (latStr === '' || lngStr === '') return;

            const latlng = [Number(latStr), Number(lngStr)];
            if (!latlng.every(Number.isFinite)) return;

            // syncInputs false supaya input yang sedang diketik tidak ditimpa
            const m = createMarker(latlng, { syncInputs: false });
            if (m) {
                // Bergeser menuju marker yang baru diaktifkan
                map.panTo(m.getLatLng(), { animate: true });
            }
        }

        document.querySelectorAll('[data-marker]').forEach(input => {
            input.addEventListener('input', handleInput);
        });

        // Klik peta (klik di atas circle/polygon juga ikut ter-bubble ke map)
        map.on('click', function (e) {
            createMarker(e.latlng);
        });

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
            if (locating) return; // cegah request dobel saat masih mencari
            locating = true;
            showInfo('Mencari lokasi user...', 'secondary');

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    locating = false;
                    const { latitude, longitude, accuracy } = position.coords;

                    // Batasan dibaca SAAT INI (bukan saat tombol diklik),
                    // jadi kalau circle/polygon sudah dinonaktifkan, marker bebas dipasang
                    const m = createMarker([latitude, longitude]);
                    if (!m) return; // di luar batasan aktif, pesan sudah ditampilkan

                    // Pindah & zoom ke lokasi user (panTo saja tidak terlihat
                    // jika lokasi jauh dari area batasan sebelumnya)
                    map.stop();
                    map.flyTo(m.getLatLng(), Math.max(map.getZoom(), 16), { duration: 1.5 });

                    const prefix = boundary
                        ? `Batasan aktif: <b>${boundary.type}</b> – ${boundary.label}. `
                        : 'Batasan: <b>tidak ada</b>. ';
                    showInfo(`${prefix}Lokasi user ditemukan (akurasi ± ${Math.round(accuracy)} m).`, 'success');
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
                {
                    enableHighAccuracy: true,
                    timeout: 10000, // tanpa timeout, request bisa menggantung selamanya
                    maximumAge: 0   // selalu ambil posisi baru, bukan cache
                }
            );
        }

        // Es module tidak otomatis menjadikan fungsi sebagai properti global / window
    </script>
<?= $this->endSection() ?>