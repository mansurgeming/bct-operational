<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// $routes->get('/', 'Home::index');
// app/Config/Routes.php
$routes->get('/', 'Dashboard::index');
// app/Config/Routes.php
$routes->resource('seasons');
$routes->resource('warehouses'); 
$routes->resource('crops');
$routes->resource('cultivar-groups', ['controller' => 'CultivarGroups']);
$routes->resource('varieties');
$routes->resource('products');
$routes->resource('areas');
$routes->resource('farmers');

$routes->post('farmer-groups/(:segment)/members', 'FarmerGroups::addMember/$1');
$routes->delete('farmer-groups/(:segment)/members/(:segment)', 'FarmerGroups::removeMember/$1/$2');

// Kemudian, definisikan route resource untuk grup itu sendiri
$routes->resource('farmer-groups', ['controller' => 'FarmerGroups']);
$routes->resource('contracts'); 
$routes->post('contracts/(:segment)/disbursements', 'Contracts::addDisbursement/$1');
$routes->delete('contracts/(:segment)/disbursements/(:segment)', 'Contracts::deleteDisbursement/$1/$2');
