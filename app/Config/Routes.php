<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\ImportController;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'ImportController::index');

$routes->post('import/upload', 'ImportController::upload');
$routes->post('import/upload2','ImportController::upload_part2');