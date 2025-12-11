<?php

namespace Config;

use CodeIgniter\Routing\RouteCollection;
use Config\Services;

/**
 * @var RouteCollection $routes
 */
$routes = Services::routes();

// Default Routing
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');

// Disable Auto Routing (Better Security)
$routes->setAutoRoute(false);

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
*/

// Home / Dashboard
$routes->get('/', 'Home::index');

// File Upload
$routes->get('upload', 'FileUpload::index');
$routes->post('upload/process', 'FileUpload::process');

// Crop & Soil Data Pages
$routes->get('mapping', 'Mapping::index');
$routes->post('mapping/save', 'Mapping::save');

// APIs
$routes->post('api/upload-csv', 'Api::uploadCSV');
$routes->get('api/crops', 'Api::getCrops');
$routes->get('api/crop/(:segment)', 'Api::getCrop/$1');

