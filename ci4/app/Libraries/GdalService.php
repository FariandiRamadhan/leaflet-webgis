<?php

namespace App\Libraries;

use Config\Gdal;
use CodeIgniter\HTTP\CURLRequest;

class GdalService
{
    protected CURLRequest $client;

    public function __construct()
    {
        $config = config(Gdal::class);

        $this->client = service('curlrequest', [
            'baseURI' => $config->workerUrl,
            'timeout' => 3600,
            'connect_timeout' => 10,
        ]);
    }

    public function process(array $payload): array
    {
        $response = $this->client->post('/jobs', [
            'json' => $payload,
            'http_errors' => false,
        ]);

        return [
            'statusCode' => $response->getStatusCode(),
            'body' => json_decode(
                $response->getBody(),
                true
            ),
        ];
    }
}