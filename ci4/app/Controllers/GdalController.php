<?php

namespace App\Controllers;

use App\Libraries\GdalService;
use CodeIgniter\RESTful\ResourceController;

class GdalController extends ResourceController
{
    protected $format = 'json';

    public function info()
    {
        return $this->process([
            'operation' => 'info',
            'input' => 'cea.tif',
        ]);
    }

    public function reproject()
    {
        return $this->process([
            'operation' => 'warp',
            'input' => 'cea.tif',
            'output' => 'cea-4326.tif',
            'target_crs' => 'EPSG:4326',
        ]);
    }

    public function xyzTilesGenerator()
    {
        return $this->process([
            'operation' => 'tiles',
            'input' => 'cea-4326.tif',
            'output' => 'cea-tiles',
            'zoom' => '5-14',
        ]);
    }

    private function process(array $payload)
    {
        try {
            $gdal = new GdalService();
            $result = $gdal->process($payload);

            return $this->respond(
                $result['body'],
                $result['statusCode']
            );
        } catch (\Throwable $e) {
            log_message('error', 'GDAL: {message}', [
                'message' => $e->getMessage(),
            ]);

            return $this->failServerError(
                'Gagal menjalankan proses GDAL'
            );
        }
    }
}