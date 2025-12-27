<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/items', 'ItemController::index');

$routes->get('items/create', 'ItemController::create');
$routes->post('items/store', 'ItemController::store');

$routes->get('items/edit/(:num)', 'ItemController::edit/$1');
$routes->post('items/update/(:num)', 'ItemController::update/$1');

$routes->post('items/delete/(:num)', 'ItemController::delete/$1');

$routes->post('items/reorder', 'ItemController::reorder');
