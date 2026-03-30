<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth::login');

$routes->group('', ['filter' => 'auth'], function ($routes) {
    $routes->get('/dashboard', 'Dashboard::index');
    $routes->get('/customer', 'Customer::index');
    $routes->get('/jasa', 'Jasa::index');
    $routes->get('/invoice', 'Invoice::index');
    $routes->get('/report/invoice', 'Report::invoice');
});

$routes->get('/login', 'Auth::login');
$routes->post('/auth/processLogin', 'Auth::processLogin');
$routes->get('/logout', 'Auth::logout');

$routes->get('/dashboard', 'Dashboard::index');

$routes->get('/customer', 'Customer::index');
$routes->get('/customer/create', 'Customer::create');
$routes->post('/customer/store', 'Customer::store');
$routes->get('/customer/edit/(:num)', 'Customer::edit/$1');
$routes->post('/customer/update/(:num)', 'Customer::update/$1');
$routes->post('/customer/delete/(:num)', 'Customer::delete/$1');

$routes->post('/company/update-template', 'Company::updateTemplate');

$routes->get('/jasa', 'Jasa::index');
$routes->get('/jasa/create', 'Jasa::create');
$routes->post('/jasa/store', 'Jasa::store');
$routes->get('/jasa/edit/(:num)', 'Jasa::edit/$1');
$routes->post('/jasa/update/(:num)', 'Jasa::update/$1');
$routes->post('/jasa/delete/(:num)', 'Jasa::delete/$1');

$routes->get('/invoice', 'Invoice::index');
$routes->get('/invoice/create', 'Invoice::create');
$routes->get('/invoice/detail/(:num)', 'Invoice::detail/$1');
$routes->post('/invoice/store', 'Invoice::store');

$routes->get('/invoice/pdf/(:num)', 'Invoice::pdf/$1');

// Api untuk Select2
$routes->get('/customer/search', 'Customer::search');
$routes->get('/jasa/search', 'Jasa::search');

$routes->get('/profile', 'Profile::index');

$routes->get('/report/invoice', 'Report::invoice');

$routes->get('/report/exportPdf', 'Report::exportPdf');
$routes->get('/report/exportExcel', 'Report::exportExcel');
