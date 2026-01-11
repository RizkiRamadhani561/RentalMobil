<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

//CUSTOMERS
$routes->get('customers', 'CustomersController::index');
$routes->get('customers/create', 'CustomersController::create'); // menarik form tambah
$routes->post('customers/insert', 'CustomersController::insert'); // mengirim data ke database
$routes->get('customers/edit/(:num)', 'CustomersController::edit/$1'); //menarik data dari tabel
$routes->post('customers/update/(:num)', 'CustomersController::update/$1'); //mengirim data dari tabel
$routes->get('customers/delete/(:num)', 'CustomersController::delete/$1'); //menghapus data dari tabel

//CARS
$routes->get('cars', 'CarsController::index');
$routes->get('cars/create', 'CarsController::create');
$routes->post('cars/insert', 'CarsController::insert');
$routes->get('cars/edit/(:num)', 'CarsController::edit/$1'); 
$routes->post('cars/update/(:num)', 'CarsController::update/$1'); 
$routes->get('cars/delete/(:num)', 'CarsController::delete/$1'); 

//DRIVERS
$routes->get('drivers', 'DriversController::index');
$routes->get('drivers/create', 'DriversController::create');
$routes->post('drivers/insert', 'DriversController::insert');
$routes->get('drivers/edit/(:num)', 'DriversController::edit/$1'); 
$routes->post('drivers/update/(:num)', 'DriversController::update/$1'); 
$routes->get('drivers/delete/(:num)', 'DriversController::delete/$1');

//RENTALS
$routes->get('rentals', 'RentalsController::index');
$routes->get('rentals/create', 'RentalsController::create');
$routes->post('rentals/insert', 'RentalsController::insert');
$routes->get('rentals/detail/(:num)', 'RentalsController::detail/$1');
$routes->get('rentals/edit/(:num)', 'RentalsController::edit/$1'); 
$routes->post('rentals/update/(:num)', 'RentalsController::update/$1'); 
$routes->get('rentals/delete/(:num)', 'RentalsController::delete/$1');
$routes->get('rentals/start/(:num)', 'RentalsController::start/$1');
$routes->get('rentals/finish/(:num)', 'RentalsController::finish/$1');
$routes->get('rentals/cancel/(:num)', 'RentalsController::cancel/$1');
$routes->get('rentals/complete/(:num)', 'RentalsController::complete/$1');


// RENTAL CARS (DETAIL RENTAL)
$routes->get('rentalcars/create/(:num)', 'RentalCarsController::create/$1');
$routes->post('rentalcars/insert', 'RentalCarsController::insert');
$routes->get('rentalcars/delete/(:num)', 'RentalCarsController::delete/$1');

//PAYMENTS
$routes->get('payments', 'PaymentsController::index');
$routes->get('payments/create', 'PaymentsController::create');
$routes->post('payments/insert', 'PaymentsController::insert');