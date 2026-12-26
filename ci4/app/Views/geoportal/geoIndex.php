<?= $this->extend('layouts/adminLayout') ?>
<?= $this->section('header-leaflet') ?>
    <?= $this->include('partials/header-leaflet') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <main>
        <div class="container-fluid px-4">
            <h1>Basemaps</h1>
            <div class="row gap-4 mb-4">
                <button class="btn btn-primary col-2" data-basemap="openstreet">OpenStreetMap</button>
                <button class="btn btn-primary col-2" data-basemap="esri">Esri World Imagery</button>
                <button class="btn btn-primary col-2" data-basemap="opentopo">OpenTopoMap</button>
                <button class="btn btn-primary col-2" data-basemap="cartodb">CartoDB</button>
                <button class="btn btn-primary col-2" data-basemap="stamen_terrain">Stamen terrain</button>
                <button class="btn btn-primary col-2" data-basemap="stamen_toner">Stamen toner</button>
                <button class="btn btn-primary col-2" data-basemap="stamen_watercolor">Stamen watercolor</button>
                <button class="btn btn-primary col-2" data-basemap="mapbox_dark">Mapbox dark</button>
                <button class="btn btn-primary col-2" data-basemap="mapbox_terrain">Mapbox terrain</button>
                <button class="btn btn-primary col-2" data-basemap="mapbox_street">Mapbox street</button>
            </div>
            <div id="map" style="height: 400px"></div>
        </div>
    </main>
    <script type="module">
        import {LeafletMap, TileLayer, LayersControl} from 'leaflet';
        // import L from 'leaflet';
        const basemaps = {
            openfreemap: "",
            openstreet: {
                url: 'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            },

            esri: {
                url: 'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
                attribution: 'Tiles &copy; Esri'
            },

            opentopo: {
                url: 'https://tile.opentopomap.org/{z}/{x}/{y}.png',
                attribution: 'Map data: &copy; OpenStreetMap contributors'
            },
            cartodb: {
                url: 'https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}.png',
                attribution: 'Map data: &copy; OpenStreetMap contributors'
            },
            stamen_terrain: {
                url: 'https://tiles.stadiamaps.com/tiles/stamen_terrain/{z}/{x}/{y}.png',
                attribution: 'Map data: &copy; Stamen design'
            },
            stamen_toner: {
                url: 'https://tiles.stadiamaps.com/tiles/stamen_toner/{z}/{x}/{y}.png',
                attribution: 'Map data: &copy; Stamen design'
            },
            stamen_watercolor: {
                url: 'https://tiles.stadiamaps.com/tiles/stamen_watercolor/{z}/{x}/{y}.png',
                attribution: 'Map data: &copy; Stamen design'
            },
            mapbox_dark: {
                url: 'https://api.mapbox.com/styles/v1/mapbox/dark-v10/tiles/{z}/{x}/{y}?access_token=' + "<?= env("mapbox_access_token","") ?>",
                attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors, ' + 
                            '<a href="https://creativecommons.org/licenses/by-sa/2.0/">CC-BY-SA</a>, ' +
                            'Imagery © <a href="https://www.mapbox.com/">Mapbox</a>',
                id: 'mapbox/dark-v10'
            },
            mapbox_terrain: {
                url: "https://api.mapbox.com/styles/v1/mapbox/satellite-v9/tiles/{z}/{x}/{y}?access_token=" + "<?= env("mapbox_access_token","") ?>",
                attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors, ' +
                            '<a href="https://creativecommons.org/licenses/by-sa/2.0/">CC-BY-SA</a>, ' +
                            'Imagery © <a href="https://www.mapbox.com/">Mapbox</a>',
                id: "mapbox/satellite-v9"
            },
            mapbox_street: {
                url: "https://api.mapbox.com/styles/v1/mapbox/streets-v11/tiles/{z}/{x}/{y}?access_token="+ "<?= env("mapbox_access_token","") ?>",
                attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors, ' +
                            '<a href="https://creativecommons.org/licenses/by-sa/2.0/">CC-BY-SA</a>, ' +
                            'Imagery © <a href="https://www.mapbox.com/">Mapbox</a>',
            id: "mapbox/streets-v11"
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
    

        // new LayersControl(basemaps,{},{collapsed: true}).addTo(map);

        function basemapHandler(name = "openstreet"){
            console.log("basemap", name)
            let selectedBasemap
            if(!name){
                selectedBasemap = basemaps["openstreet"]
            }else{
                selectedBasemap = basemaps[name]
            }
            map.removeLayer(currentBaseMap)

            currentBaseMap = new TileLayer(
                selectedBasemap.url,
                { 
                    minZoom: 4,
                    maxZoom: 19,
                    attribution: selectedBasemap.attribution 
                }
            ).addTo(map)
        }

        // tanpa menjadikan global function
        document.querySelectorAll('[data-basemap]')
        .forEach(button => {
            button.addEventListener('click', () => {
                basemapHandler(button.dataset.basemap);
            });
        });

        // const layerControl = map.control.layers(basemaps)

        // Es module tidak otomatis menjadikan fungsi sebagai properti global / window
        // window.basemapHandler = function(name) {
        //     console.log(name);
        // };

    </script>
<?= $this->endSection() ?>