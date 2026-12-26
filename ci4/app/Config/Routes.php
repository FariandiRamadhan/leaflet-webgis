<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->group('geo', static function ($routes) {
    $routes->get('', 'GeoController::index');
    $routes->get('markers', 'GeoController::markers');
    $routes->get('circles', 'GeoController::circles');
    $routes->get('polylines', 'GeoController::polylines');
    $routes->get('polygons', 'GeoController::polygons');
    $routes->get('geojson', 'GeoController::geojson');
    $routes->get('api/getgeojson/(:segment)', 'GeoController::getGeojson/$1');
    $routes->get('location', 'GeoController::location');
    $routes->get('auto-route', 'GeoController::auto_route');
    $routes->get('layers', 'GeoController::layers');
    $routes->get('maps', 'GeoController::maps');

});
$routes->group('gdal', static function ($routes) {
    $routes->get('info', 'GdalController::info');
    $routes->post('reproject', 'GdalController::reproject');
    $routes->get('xyz-tiles-generator', 'GdalController::xyzTilesGenerator');
});

