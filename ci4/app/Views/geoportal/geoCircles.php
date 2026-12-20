<?= $this->extend('layouts/adminLayout') ?>
<?= $this->section('header-leaflet') ?>
    <?= $this->include('partials/header-leaflet') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <main>
        <div class="container-fluid px-4">
            <h1>Circles</h1>
            <div class="flex gap-4 input-group mb-4">
                <div>
                    <input type="checkbox" data-circle="0" id="circle1">
                    <label for="circle1">Circle1</label>
                </div>
                <div>
                    <input type="checkbox" data-circle="1" id="circle2">
                    <label for="circle2">Circle2</label>
                </div>
                <div>
                    <input type="checkbox" data-circle="2" id="circle3">
                    <label for="circle3">Circle3</label>
                </div>
                <div>
                    <input type="checkbox" data-circle="3" id="circle4">
                    <label for="circle4">Circle4</label>
                </div>
            </div>
            <div id="map" style="height: 400px"></div>
        </div>
    </main>
    <script type="module">
        import {LeafletMap, TileLayer, Circle, FeatureGroup, Popup, Icon} from 'leaflet';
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

        // opt radius dihitung dalam meter

        const circles = [
            {
                latlng: [-6.430217449334784, 106.85556471945502],
                attributes: {
                    color: 'rgb(22, 14, 51)',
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
                latlng: [-6.418260541876658, 106.84412598216407],
                attributes: {
                    color: 'rgb(24, 65, 34)',
                    fillColor: 'rgb(71, 199, 46)',
                    fillOpacity: 0.5,
                    radius: 400
                },
                message: "<b>Studio Alam TVRI</b>",
                icon: {
                    iconUrl: "/assets/markers/marker-camera.png",
                }
            },
            {            
                latlng: [-6.573830111681669, 106.81099289864048],
                attributes: {
                    color: 'red',
                    fillColor: '#f03',
                    fillOpacity: 0.5,
                    radius: 50
                },
                message: "<b>Lapangan Kresna</b>",
                icon: {
                    iconUrl: "/assets/markers/marker-love.png",
                }
            },
            {            
                latlng: [-6.494481255205022, 106.8333417344136],
                attributes: {
                    color: 'yellow',
                    fillColor: 'rgb(233, 236, 40)',
                    fillOpacity: 0.5,
                    radius: 400
                },
                message: "<b>Stadion Pakansari</b>",
            },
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

        const circleLayers = [];
        let icon = {};

        circles.forEach((circle, index) => {
            if (circle.icon){
                icon = new LeafIcon(circle.icon)
                circleLayers[index] = new Circle(circle.latlng, {...circle.attributes,icon}).bindPopup(circle.message);
            }else{
                circleLayers[index] = new Circle(circle.latlng, circle.attributes).bindPopup(circle.message);
            }
        });

        // Handler checkbox
        document.querySelectorAll('[data-circle]').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const index = Number(this.dataset.circle);
                const circle = circleLayers[index];

                if (this.checked) {
                    // Tambahkan circle
                    circle.addTo(map);

                    // Zoom menuju circle yang baru diaktifkan
                    map.flyTo(circle.getLatLng(), 16, {
                        duration: 1
                    });

                } else {
                    // Hapus circle
                    map.removeLayer(circle);

                    // Ambil circle yang masih aktif
                    const activeCircles = circleLayers.filter(circle =>
                        map.hasLayer(circle)
                    );

                    // Sesuaikan zoom berdasarkan circle aktif
                    if (activeCircles.length > 0) {
                        const group = new FeatureGroup(activeCircles);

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