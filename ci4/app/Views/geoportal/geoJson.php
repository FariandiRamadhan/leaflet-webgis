<?= $this->extend('layouts/adminLayout') ?>

<?= $this->section('header-leaflet') ?>
    <?= $this->include('partials/header-leaflet') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <main>
        <div class="container-fluid px-4">
            <h1>GeoJson</h1>
            <div class="flex gap-4 input-group mb-4">
                <?php foreach($datas as $key => $data):?>
                <div>
                    <input type="checkbox" data-provinsi="<?= $key ?>" id="<?= 'provinsi-' . $data['label'] ?>">
                    <label for="<?= 'provinsi-' . $data['label'] ?>"><?= $data['label'] ?></label>
                </div>
                <?php endforeach?>
            </div>
            <div id="map" style="height: 400px"></div>
        </div>
    </main>
    <script type="module">
        import {LeafletMap, TileLayer, GeoJSON, FeatureGroup, Popup, Icon} from 'leaflet';
        // import L from 'leaflet';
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

        

        const provinsi = <?= json_encode($datas, JSON_UNESCAPED_SLASHES) ?>;

        // Cache GeoJSON berdasarkan index
        const geoJsonCache = {};

        // Cache instance layer Leaflet
        const geoJsonLayers = [];

        // Cache Promise request yang sedang berjalan
        const pendingRequests = {};

        // Daftar provinsi yang aktif
        const selectedProvinsi = new Set();

        document.querySelectorAll('[data-provinsi]').forEach(checkbox => {
            checkbox.addEventListener('change', async function () {
                const index = Number(this.dataset.provinsi);
                const item = provinsi[index];

                if (this.checked) {
                    selectedProvinsi.add(index);

                    await loadProvinsi(index, item);
                } else {
                    selectedProvinsi.delete(index);

                    // Hapus layer dari peta, bukan cache
                    if (geoJsonLayers[index]) {
                        map.removeLayer(geoJsonLayers[index]);
                        console.log("layers", geoJsonLayers)
                        // Ambil polygon yang masih aktif
                        const activeGeojson = geoJsonLayers.filter(geojson =>
                            map.hasLayer(geojson)
                        );

                        // Sesuaikan zoom berdasarkan polygon aktif
                        if (activeGeojson.length > 0) {
                            const group = new FeatureGroup(activeGeojson);

                            map.fitBounds(group.getBounds(), {
                                padding: [50, 50],
                                maxZoom: 16
                            });
                        }
                    }
                }
            });
        });

        async function loadProvinsi(index, item) {

            // Jika layer sudah dibuat, gunakan kembali
            if (geoJsonLayers[index]) {
                if (!map.hasLayer(geoJsonLayers[index])) {
                    geoJsonLayers[index].addTo(map);

                    // Zoom menuju polygon yang baru diaktifkan
                    map.flyToBounds(geoJsonLayers[index].getBounds(), {
                        padding: [50, 50],
                        duration: 1.5,
                        maxZoom: 16
                    });
                }
                return;
            }

            // Jika belum ada cache, lakukan fetch
            if (!Object.hasOwn(geoJsonCache, index)) {

                if (!pendingRequests[index]) {
                    pendingRequests[index] = fetch(`<?= base_url('geo/api/getgeojson/') ?>${item.file}`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        geoJsonCache[index] = data;
                        return data;
                    });
                }

                try {
                    await pendingRequests[index];
                } catch (error) {
                    console.error(error);
                    return;
                } finally {
                    delete pendingRequests[index];
                }
            }

            // Pastikan checkbox masih aktif
            if (!selectedProvinsi.has(index)) return;

            // Buat layer hanya sekali
            geoJsonLayers[index] = new GeoJSON(
                geoJsonCache[index],
                {
                    style: {
                        color: '#3388ff',
                        weight: 1,
                        fillOpacity: 0.3
                    }
                }
            );

            geoJsonLayers[index].addTo(map);

            // Zoom menuju polygon yang baru diaktifkan
            map.flyToBounds(geoJsonLayers[index].getBounds(), {
                padding: [50, 50],
                duration: 1.5,
                maxZoom: 16
            });
        }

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

        const popup = new Popup();

        function onMapClick(e) {
            popup
                .setLatLng(e.latlng)
                .setContent("You clicked the map at " + e.latlng.toString())
                .openOn(map);
        }

        map.on('click', onMapClick);

        // const layerControl = map.control.layers(basemaps)

        // Es module tidak otomatis menjadikan fungsi sebagai properti global / window
        // window.basemapHandler = function(name) {
        //     console.log(name);
        // };

    </script>
<?= $this->endSection() ?>