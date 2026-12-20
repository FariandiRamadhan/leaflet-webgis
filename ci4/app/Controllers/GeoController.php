<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class GeoController extends BaseController
{
    public function index()
    {
        return view("geoportal/geoIndex");
    }
    public function markers()
    {
        return view("geoportal/geoMarkers");
    }
    public function circles()
    {
        return view("geoportal/geoCircles");
    }
    public function polylines()
    {
        return view("geoportal/geoPolylines");
    }
    public function polygons()
    {
        return view("geoportal/geoPolygons");
    }
    public function geojson()
    {
        $path = FCPATH . 'assets/geojson-provinsi';

        $files = directory_map($path, 0);

        $result = [];

        foreach ($files as $file) {
            if (is_string($file) && pathinfo($file, PATHINFO_EXTENSION) === 'geojson') {
                $name = pathinfo($file, PATHINFO_FILENAME);

                $result[] = [
                    'label' => ucwords(str_replace('-', ' ', $name)),
                    'value' => $name,
                    'file'  => $file
                ];
            }
        }

        return view("geoportal/geoJson", ["datas" => $result]);
    }
    public function getGeojson($filename)
    {
        // Validasi nama file
        // if (!preg_match('/^[a-z0-9-]+$/i', $filename)) {
        //     return $this->response
        //         ->setStatusCode(400)
        //         ->setJSON(['message' => 'Nama file tidak valid']);
        // }

        $path = FCPATH . 'assets/geojson-provinsi/' . $filename;

        if (!is_file($path)) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON(['path' => $path, 'message' => 'File tidak ditemukan']);
        }

        $content = file_get_contents($path);

        $data = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return $this->response
                ->setStatusCode(500)
                ->setJSON(['message' => 'Format JSON tidak valid']);
        }

        return $this->response->setJSON($data);
    }

    public function location()
    {
        return view("geoportal/geoLocation");
    }

    public function auto_route()
    {
        return view("geoportal/geoAutoRoute");
    }
}
