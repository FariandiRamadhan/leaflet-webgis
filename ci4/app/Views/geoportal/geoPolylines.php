<?= $this->extend('layouts/adminLayout') ?>
<?= $this->section('header-leaflet') ?>
    <?= $this->include('partials/header-leaflet') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <main>
        <div class="container-fluid px-4">
            <h1>Polylines</h1>
            <div class="flex gap-4 input-group mb-4">
                <div>
                    <input type="checkbox" data-polyline="0" id="polyline1">
                    <label for="polyline1">Polyline1</label>
                </div>
                <div>
                    <input type="checkbox" data-polyline="1" id="polyline2">
                    <label for="polyline2">Polyline2</label>
                </div>
                <div>
                    <input type="checkbox" data-polyline="2" id="polyline3">
                    <label for="polyline3">Polyline3</label>
                </div>
                <div>
                    <input type="checkbox" data-polyline="3" id="polyline4">
                    <label for="polyline4">Polyline4</label>
                </div>
            </div>
            <div id="map" style="height: 400px"></div>
        </div>
    </main>
    <script type="module">
        import {LeafletMap, TileLayer, Polyline, FeatureGroup, Popup, Icon} from 'leaflet';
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

        // new Icon({
        //     iconUrl: 'leaf-green.png',
        //     shadowUrl: 'leaf-shadow.png',
        //     iconSize:     [38, 95], // size of the icon
        //     shadowSize:   [50, 64], // size of the shadow
        //     iconAnchor:   [22, 94], // point of the icon which will correspond to marker's location
        //     shadowAnchor: [4, 62],  // the same for the shadow
        //     popupAnchor:  [-3, -76] // point from which the popup should open relative to the iconAnchor
        // });

        const polylines = [
            {
                latlng: [
                    [-6.430771, 106.852795],
                    [-6.430936, 106.853139],
                    [-6.430113, 106.853457],
                    [-6.430155, 106.853878],
                    [-6.42999, 106.853919],
                    [-6.430001, 106.854058],
                    [-6.429878, 106.854251],
                    [-6.429937, 106.854385],
                    [-6.430289, 106.855469]
                ],
                attributes: {
                    color: 'blue',
                    width: 2,
                    fillColor: 'rgb(40, 19, 117)',
                    fillOpacity: 0.5,
                    radius: 12
                },
                message: "<b>Politeknik LP3I Depok</b>",
                icon: {
                    iconUrl: "/assets/markers/marker-univ.png",
                }
            },
            {
                latlng: [
                    [-6.430771, 106.852795],
                    [-6.430936, 106.853139],
                    [-6.430113, 106.853457],
                    [-6.430155, 106.853878],
                    [-6.42999, 106.853919],
                    [-6.430001, 106.854058],
                    [-6.429878, 106.854251],
                    [-6.429937, 106.854385],
                    [-6.43036, 106.85579],
                    [-6.433515, 106.855098],
                    [-6.434158, 106.854799],
                    [-6.436044, 106.852902],
                    [-6.435953, 106.849989],
                    [-6.437021, 106.847059],
                    [-6.436445, 106.843671],
                    [-6.435004, 106.841982],
                    [-6.434568, 106.840733],
                    [-6.434715, 106.839198],
                    [-6.433468, 106.8383],
                    [-6.43351, 106.837777],
                    [-6.433441, 106.837659],
                    [-6.433295, 106.836992],
                    [-6.432982, 106.83474],
                    [-6.431484, 106.834908],
                    [-6.427336, 106.836877],
                    [-6.421656, 106.838018],
                    [-6.42164, 106.838651],
                    [-6.421144, 106.839054],
                    [-6.419966, 106.839602],
                    [-6.420206, 106.8406],
                    [-6.41611, 106.841923],
                    [-6.4172, 106.843208]
                ],
                attributes: {
                    color: 'green',
                    fillColor: 'rgb(40, 19, 117)',
                    fillOpacity: 0.5,
                    radius: 12
                },
                message: "<b>Studio Alam TVRI</b>",
                icon: {
                    iconUrl: "/assets/markers/marker-univ.png",
                }
            },
            {
                latlng: [
                    [-6.430771, 106.852795],
                    [-6.430936, 106.853139],
                    [-6.430113, 106.853457],
                    [-6.430155, 106.853878],
                    [-6.42999, 106.853919],
                    [-6.430001, 106.854058],
                    [-6.429878, 106.854251],
                    [-6.429937, 106.854385],
                    [-6.43036, 106.85579],
                    [-6.433515, 106.855098],
                    [-6.434158, 106.854799],
                    [-6.436046, 106.852874],
                    [-6.436798, 106.852322],
                    [-6.437241, 106.852188],
                    [-6.438431, 106.852155],
                    [-6.43927, 106.852483],
                    [-6.440354, 106.852991],
                    [-6.441528, 106.853162],
                    [-6.444089, 106.853366],
                    [-6.448992, 106.853196],
                    [-6.451207, 106.853647],
                    [-6.456811, 106.855776],
                    [-6.458105, 106.856184],
                    [-6.460026, 106.856138],
                    [-6.463951, 106.856347],
                    [-6.466655, 106.854744],
                    [-6.473281, 106.84825],
                    [-6.474377, 106.847698],
                    [-6.475758, 106.846917],
                    [-6.476577, 106.84657],
                    [-6.47796, 106.844987],
                    [-6.481971, 106.843733],
                    [-6.484307, 106.843846],
                    [-6.487908, 106.843405],
                    [-6.48923, 106.843769],
                    [-6.491026, 106.844935],
                    [-6.492784, 106.845286],
                    [-6.50781, 106.842639],
                    [-6.510505, 106.842685],
                    [-6.514759, 106.839316],
                    [-6.515905, 106.837996],
                    [-6.520576, 106.834575],
                    [-6.524875, 106.833107],
                    [-6.527087, 106.831218],
                    [-6.537309, 106.826845],
                    [-6.544125, 106.826098],
                    [-6.546427, 106.824751],
                    [-6.549157, 106.822448],
                    [-6.554138, 106.819798],
                    [-6.556445, 106.815838],
                    [-6.560005, 106.813611],
                    [-6.561566, 106.811644],
                    [-6.568085, 106.809311],
                    [-6.572819, 106.80843],
                    [-6.573053, 106.809396],
                    [-6.573384, 106.809331],
                    [-6.573746, 106.810994]
                ],
                attributes: {
                    color: 'rgb(207, 20, 36)',
                    fillColor: 'rgb(40, 19, 117)',
                    fillOpacity: 0.5,
                    radius: 12
                },
                message: "<b>Lapangan Kresna</b>",
                icon: {
                    iconUrl: "/assets/markers/marker-univ.png",
                }
            },
            {
                latlng: [
                    [-6.430771, 106.852795],
                    [-6.430936, 106.853139],
                    [-6.430113, 106.853457],
                    [-6.430155, 106.853878],
                    [-6.42999, 106.853919],
                    [-6.430001, 106.854058],
                    [-6.429878, 106.854251],
                    [-6.429937, 106.854385],
                    [-6.43036, 106.85579],
                    [-6.433515, 106.855098],
                    [-6.434158, 106.854799],
                    [-6.436046, 106.852874],
                    [-6.436798, 106.852322],
                    [-6.437241, 106.852188],
                    [-6.438431, 106.852155],
                    [-6.43927, 106.852483],
                    [-6.440354, 106.852991],
                    [-6.441528, 106.853162],
                    [-6.444089, 106.853366],
                    [-6.448992, 106.853196],
                    [-6.451207, 106.853647],
                    [-6.456811, 106.855776],
                    [-6.458105, 106.856184],
                    [-6.460026, 106.856138],
                    [-6.463951, 106.856347],
                    [-6.466655, 106.854744],
                    [-6.473281, 106.84825],
                    [-6.474377, 106.847698],
                    [-6.475758, 106.846917],
                    [-6.476577, 106.84657],
                    [-6.47796, 106.844987],
                    [-6.481971, 106.843733],
                    [-6.484307, 106.843846],
                    [-6.487908, 106.843405],
                    [-6.48923, 106.843769],
                    [-6.491026, 106.844935],
                    [-6.492784, 106.845286],
                    [-6.50781, 106.842639],
                    [-6.510505, 106.842685],
                    [-6.514759, 106.839316],
                    [-6.515945, 106.837997],
                    [-6.51851, 106.836131],
                    [-6.515376, 106.833105],
                    [-6.503172, 106.834247],
                    [-6.501393, 106.833005],
                    [-6.497747, 106.833306]
                ],
                attributes: {
                    color: 'yellow',
                    fillColor: 'rgb(40, 19, 117)',
                    fillOpacity: 0.5,
                    radius: 12
                },
                message: "<b>Stadion Pakansari</b>",
                icon: {
                    iconUrl: "/assets/markers/marker-univ.png",
                }
            }
        ]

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

        const polylineLayers = [];
        let icon = {};

        polylines.forEach((polyline, index) => {
            if (polyline.icon){
                icon = new LeafIcon(polyline.icon)
                polylineLayers[index] = new Polyline(polyline.latlng, {...polyline.attributes,icon}).bindPopup(polyline.message);
            }else{
                polylineLayers[index] = new Polyline(polyline.latlng, polyline.attributes).bindPopup(polyline.message);
            }
        });

        // Handler checkbox
        document.querySelectorAll('[data-polyline]').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const index = Number(this.dataset.polyline);
                const polyline = polylineLayers[index];

                if (this.checked) {
                    // Tambahkan polyline
                    polyline.addTo(map);

                    // Zoom menuju polyline yang baru diaktifkan
                    map.flyToBounds(polyline.getBounds(), {
                        padding: [50, 50],
                        duration: 1.5,
                        maxZoom: 16
                    });

                } else {
                    // Hapus polyline
                    map.removeLayer(polyline);

                    // Ambil polyline yang masih aktif
                    const activePolylines = polylineLayers.filter(polyline =>
                        map.hasLayer(polyline)
                    );

                    // Sesuaikan zoom berdasarkan polyline aktif
                    if (activePolylines.length > 0) {
                        const group = new FeatureGroup(activePolylines);

                        map.fitBounds(group.getBounds(), {
                            padding: [50, 50],
                            maxZoom: 16
                        });
                    }
                }
            });
        });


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