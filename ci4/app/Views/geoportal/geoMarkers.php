<?= $this->extend('layouts/adminLayout') ?>
<?= $this->section('header-leaflet') ?>
    <?= $this->include('partials/header-leaflet') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <main>
        <div class="container-fluid px-4">
            <h1>Markers</h1>
            <div class="flex gap-4 input-group mb-4">
                <div>
                    <input type="checkbox" data-marker="0" id="pin1">
                    <label for="pin1">Pin1</label>
                </div>
                <div>
                    <input type="checkbox" data-marker="1" id="pin2">
                    <label for="pin2">Pin2</label>
                </div>
                <div>
                    <input type="checkbox" data-marker="2" id="pin3">
                    <label for="pin3">Pin3</label>
                </div>
                <div>
                    <input type="checkbox" data-marker="3" id="pin4">
                    <label for="pin4">Pin4</label>
                </div>
            </div>
            <div id="map" style="height: 400px"></div>
        </div>
    </main>
    <script type="module">
        import {LeafletMap, TileLayer, Marker, FeatureGroup, Popup, Icon} from 'leaflet';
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
        //     icon: Icon,
        //     keyboard: true, //bisa di tab / enter / spasi
        //     title: "", //tooltip saat marker dihover
        //     alt: "Marker", //text alternative
        //     zIndexOffset: 0, //atur z-index, cocok untuk marker bertumpuk
        //     opacity: 1, //stroke opacity
        //     rotation: null, //rotasi icon disekitar icon anchor
        //     riseOnHover: false, //berada pada top z-index ketika di hover
        //     riseOffset: 250, //offset z-index
        //     pane: "markerPane", //wadah atau layer container untuk mengatur urutan z-index dari tempat icon ditambahkan
        //     shadowPane: "shadowPane", //wadah atau layer container untuk mengatur urutan z-index dari tempat bayangan icon ditambahkan
        //     bubblingPointerEvents: true, //trigger event yang sama saat diklik, kecuali stopPropagation dideklarasikan
        //     autoPanOnFocus: true, // menggeser tanpa zoom kearah marker saat fokus
        // }

        // new Icon({
        //     iconUrl: 'leaf-green.png',
        //     shadowUrl: 'leaf-shadow.png',
        //     iconSize:     [38, 95], // size of the icon
        //     shadowSize:   [50, 64], // size of the shadow
        //     iconAnchor:   [22, 94], // point of the icon which will correspond to marker's location
        //     shadowAnchor: [4, 62],  // the same for the shadow
        //     popupAnchor:  [-3, -76] // point from which the popup should open relative to the iconAnchor
        // });

        const markers = [
            {
                latlng: [-6.430217449334784, 106.85556471945502],
                message: "<b>Politeknik LP3I Depok</b>",
                icon: {
                    iconUrl: "/assets/markers/marker-univ.png",
                }
            },
            {            
                latlng: [-6.418260541876658, 106.84412598216407],
                message: "<b>Studio Alam TVRI</b>",
                icon: {
                    iconUrl: "/assets/markers/marker-camera.png",
                }
            },
            {            
                latlng: [-6.573830111681669, 106.81099289864048],
                message: "<b>Lapangan Kresna</b>",
                icon: {
                    iconUrl: "/assets/markers/marker-love.png",
                }
            },
            {            
                latlng: [-6.494481255205022, 106.8333417344136],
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

        const markerLayers = [];
        let icon = {};

        markers.forEach((marker, index) => {
            if (marker.icon){
                icon = new LeafIcon(marker.icon)
                markerLayers[index] = new Marker(marker.latlng, {icon}).bindPopup(marker.message);
            }else{
                markerLayers[index] = new Marker(marker.latlng).bindPopup(marker.message);
            }
        });

        // Handler checkbox
        document.querySelectorAll('[data-marker]').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const index = Number(this.dataset.marker);
                const marker = markerLayers[index];

                if (this.checked) {
                    // Tambahkan marker
                    marker.addTo(map);

                    // Zoom menuju marker yang baru diaktifkan
                    map.flyTo(marker.getLatLng(), 16, {
                        duration: 1
                    });

                } else {
                    // Hapus marker
                    map.removeLayer(marker);

                    // Ambil marker yang masih aktif
                    const activeMarkers = markerLayers.filter(marker =>
                        map.hasLayer(marker)
                    );

                    // Sesuaikan zoom berdasarkan marker aktif
                    if (activeMarkers.length > 0) {
                        const group = new FeatureGroup(activeMarkers);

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