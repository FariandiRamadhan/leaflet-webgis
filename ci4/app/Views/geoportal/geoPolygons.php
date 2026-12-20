<?= $this->extend('layouts/adminLayout') ?>
<?= $this->section('header-leaflet') ?>
    <?= $this->include('partials/header-leaflet') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <main>
        <div class="container-fluid px-4">
            <h1>Polygons</h1>
            <div class="flex gap-4 input-group mb-4">
                <div>
                    <input type="checkbox" data-polygon="0" id="polygon1">
                    <label for="polygon1">Polygon1</label>
                </div>
                <div>
                    <input type="checkbox" data-polygon="1" id="polygon2">
                    <label for="polygon2">Polygon2</label>
                </div>
                <div>
                    <input type="checkbox" data-polygon="2" id="polygon3">
                    <label for="polygon3">Polygon3</label>
                </div>
                <div>
                    <input type="checkbox" data-polygon="3" id="polygon4">
                    <label for="polygon4">Polygon4</label>
                </div>
            </div>
            <div id="map" style="height: 400px"></div>
        </div>
    </main>
    <script type="module">
        import {LeafletMap, TileLayer, Polygon, FeatureGroup, Popup, Icon} from 'leaflet';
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

        // options = {
        //     stroke: true, //beri stroke atau tidak
        //     color: "red",
        //     weight: 3,
        //     opacity: 1, //stroke opacity
        //     lineCap: "round", //bentuk ujung dari line 
        //     lineJoin: "round", //bentuk potongan line / sudut, opt: arcs | bevel | miter | miter-clip | round
        //     dashArray: null, //menentukan apakah dash, dan berapa gap-nya, opt: "0 4 0", "3", "4 1"
        //     dashOffset: "", // menggeser posisi dash, opt: "3" (pulled), "-3" (pushed)
        //     fill: true, //diisi warna atau tidak
        //     fillColor: "red",
        //     fillOpacity: 1,
        //     fillRule: "evenodd", //algoritma untuk menentukan mana yang bagian dalam dari shape, opt: nonzero
        //     bubblingPointerEvents: true, //trigger event yang sama saat diklik, kecuali stopPropagation dideklarasikan
        //     renderer: Renderer, //gunakan spesifik renderer, default svg
        //     className: "abc" //custom class untuk element (svg only), digunakan ketika element dibuat
        // }

        const polygons = [
            {
                latlng: [
                    [-5.82, 105.90],
                    [-5.20, 106.41],
                    [-5.20, 106.80],
                    [-5.80, 108.00],
                    [-5.59, 109.50],
                    [-5.59, 112.37],
                    [-5.59, 112.79],
                    [-6.76, 114.43],
                    [-6.87, 116.37],
                    [-8.00, 115.70],
                    [-9.00, 115.78],
                    [-8.90, 114.40],
                    [-8.80, 113.00],
                    [-8.80, 111.00],
                    [-7.80, 104.90],
                    [-6.50, 105.10],
                    [-5.95, 105.90]
                ],
                attributes: {
                    color: 'blue',
                    width: 2,
                    fillColor: 'rgb(75, 32, 231)',
                    fillOpacity: 0.5,
                },
                message: "<b>Politeknik LP3I Depok</b>",
                icon: {
                    iconUrl: "/assets/markers/marker-univ.png",
                }
            },
            {
                latlng: [
                    [-6.430254, 106.855412],
                    [-6.43031, 106.855698],
                    [-6.430235, 106.855729],
                    [-6.430134, 106.855453]
                ],
                attributes: {
                    color: 'blue',
                    width: 2,
                    fillColor: 'rgb(75, 32, 231)',
                    fillOpacity: 0.5,
                },
                message: "<b>Politeknik LP3I Depok</b>",
                icon: {
                    iconUrl: "/assets/markers/marker-univ.png",
                }
            },
            {
                latlng: [
                    [-6.415923, 106.842058],
                    [-6.416083, 106.843185],
                    [-6.415518, 106.843756],
                    [-6.415038, 106.844553],
                    [-6.415198, 106.844692],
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
                    color: 'green',
                    fillColor: 'rgb(38, 207, 32)',
                    fillOpacity: 0.5,
                },
                message: "<b>Studio Alam TVRI</b>",
                icon: {
                    iconUrl: "/assets/markers/marker-univ.png",
                }
            },
            {
                latlng: [
                    [-6.57373, 106.810885],
                    [-6.573879, 106.81162],
                    [-6.574805, 106.811417],
                    [-6.574594, 106.810688]
                ],
                attributes: {
                    color: 'red',
                    fillColor: 'rgb(236, 42, 28)',
                    fillOpacity: 0.5,
                },
                message: "<b>Lapangan Kresna</b>",
                icon: {
                    iconUrl: "/assets/markers/marker-univ.png",
                }
            },
            {
                latlng: [
                    [-6.492142, 106.833295],
                    [-6.492867, 106.831536],
                    [-6.493656, 106.830849],
                    [-6.494892, 106.830506],
                    [-6.496214, 106.830742],
                    [-6.497451, 106.831772],
                    [-6.49792, 106.833145],
                    [-6.497557, 106.834798],
                    [-6.495767, 106.836214],
                    [-6.494416, 106.8362],
                    [-6.493315, 106.835635],
                    [-6.492334, 106.834197]
                ],
                attributes: {
                    color: 'yellow',
                    fillColor: 'rgb(165, 187, 41)',
                    fillOpacity: 0.5,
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

        const polygonLayers = [];
        let icon = {};

        polygons.forEach((polygon, index) => {
            if (polygon.icon){
                icon = new LeafIcon(polygon.icon)
                polygonLayers[index] = new Polygon(polygon.latlng, {...polygon.attributes,icon}).bindPopup(polygon.message);
            }else{
                polygonLayers[index] = new Polygon(polygon.latlng, polygon.attributes).bindPopup(polygon.message);
            }
        });

        // Handler checkbox
        document.querySelectorAll('[data-polygon]').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const index = Number(this.dataset.polygon);
                const polygon = polygonLayers[index];

                if (this.checked) {
                    // Tambahkan polygon
                    polygon.addTo(map);

                    // Zoom menuju polygon yang baru diaktifkan
                    map.flyToBounds(polygon.getBounds(), {
                        padding: [50, 50],
                        duration: 1.5,
                        maxZoom: 16
                    });

                } else {
                    // Hapus polygon
                    map.removeLayer(polygon);
                    console.log("layers", polygonLayers)

                    // Ambil polygon yang masih aktif
                    const activePolygons = polygonLayers.filter(polygon =>
                        map.hasLayer(polygon)
                    );

                    // Sesuaikan zoom berdasarkan polygon aktif
                    if (activePolygons.length > 0) {
                        const group = new FeatureGroup(activePolygons);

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