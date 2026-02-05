<?php

use CodeIgniter\Router\RouteCollection;

/** 
 * @var RouteCollection $routes
 */




$routes->get('/', 'AuthController::registerForm');
$routes->post('register', 'AuthController::register');

$routes->get('login', 'AuthController::loginForm');
$routes->post('login', 'AuthController::login');

$routes->get('logout', 'AuthController::logout');

// Dashboard
$routes->get('dashboard', 'DashboardController::index');


// Routes
$routes->get('routes', 'RouteController::index');
$routes->get('routes/create', 'RouteController::create');
$routes->post('routes/store', 'RouteController::store');
$routes->get('routes/edit/(:num)', 'RouteController::edit/$1');
$routes->post('routes/update/(:num)', 'RouteController::update/$1');
$routes->post('routes/delete/(:num)', 'RouteController::delete/$1');


// Pickup points 
$routes->get('pickup-points', 'PickupPointController::index');
$routes->post('pickup-points/store', 'PickupPointController::store');
$routes->post('pickup-points/update/(:num)', 'PickupPointController::update/$1');
$routes->post('pickup-points/delete/(:num)', 'PickupPointController::delete/$1');



// Merge
$routes->get('route-pickup-merge', 'RoutePickupMergeController::index');
$routes->get('route-pickup-merge/create', 'RoutePickupMergeController::create');
$routes->post('route-pickup-merge/store', 'RoutePickupMergeController::store');
$routes->get('route-pickup-merge/edit/(:num)', 'RoutePickupMergeController::edit/$1');
$routes->post('route-pickup-merge/update/(:num)', 'RoutePickupMergeController::update/$1');
$routes->get('route-pickup-merge/delete/(:num)', 'RoutePickupMergeController::delete/$1');


// Vehicle
$routes->get('vehicles', 'VehicleController::index');
$routes->post('vehicles/store', 'VehicleController::store');
$routes->post('vehicles/update/(:num)', 'VehicleController::update/$1');
$routes->post('vehicles/delete/(:num)', 'VehicleController::delete/$1');


// Report
$routes->get('reports', 'ReportController::index');
$routes->post('report/filter', 'ReportController::filter');
