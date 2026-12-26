# leaflet-webgis
membuat webgis sederhana dengan webgis, integrasi dengan osrm untuk auto routing, dan analisis geospasial dengan turf js

## Ekstrak, partisi, dan customize osm.pbf

minimal specs wsl untuk proses data sumatera:
ram 4 gb, swap 2 gb, storage 20gb


```docker

services:
  osrm-extract:
    image: ghcr.io/project-osrm/osrm-backend:v6.0.0
    container_name: webgis-osrm-extract
    profiles:
      - preprocess
    volumes:
      - type: bind
        source: ./osrm/data
        target: /data
    command:
      - osrm-extract
      - -p
      - /opt/car.lua
      - /data/sumatra-261219.osm.pbf
    restart: "no"

  osrm-partition:
    image: ghcr.io/project-osrm/osrm-backend:v6.0.0
    container_name: webgis-osrm-partition
    profiles:
      - preprocess
    volumes:
      - type: bind
        source: ./osrm/data
        target: /data
    command:
      - osrm-partition
      - /data/sumatra-261219.osrm
    restart: "no"

  osrm-customize:
    image: ghcr.io/project-osrm/osrm-backend:v6.0.0
    container_name: webgis-osrm-customize
    profiles:
      - preprocess
    volumes:
      - type: bind
        source: ./osrm/data
        target: /data
    command:
      - osrm-customize
      - /data/sumatra-261219.osrm
    restart: "no"

  osrm:
    image: osrm/osrm-backend:v6.0.0
    container_name: webgis-osrm
    volumes:
      - type: bind
        source: ./osrm/data
        target: /data
        read_only: true
    command:
      - osrm-routed
      - --algorithm
      - mld
      - /data/sumatra-261219.osrm
    ports:
      - "5000:5000"
    restart: unless-stopped

```
## Commands
docker compose --profile preprocess run --rm osrm-extract

docker compose --profile preprocess run --rm osrm-partition

docker compose --profile preprocess run --rm osrm-customize

## Check utility gdal
docker compose --profile tools run --rm gdal gdalinfo --version

docker compose --profile tools run --rm gdal \
  gdalinfo /data/input/dem.tif

## Check wget
docker exec webgis-osrm sh -c 'command -v curl wget bash'

## Check health
docker inspect --format '{{json .State.Health}}' webgis-osrm

## Install osmium jika diperlukan
sudo apt install osmium-tool

## XYZ raster tile
membuat raster tile dengan Web Mercator (EPSG:3857)

```docker
docker compose exec gdal-worker \
  gdal2tiles \
  --xyz \
  -p mercator \
  -z 0-14 \
  -w none \
  /data/output/cea-4326.tif \
  /data/output/cea-tiles
```

Penjelasan:
- --xyz: menggunakan penomoran tile XYZ yang sesuai dengan Leaflet.
- -p mercator: menggunakan skema tile Web Mercator.
- -z 0-14: membuat tile dari zoom 0 sampai 14.
- -w none: tidak membuat halaman viewer tambahan.
