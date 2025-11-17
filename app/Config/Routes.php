<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/home/detail/(:num)', 'Home::detail/$1');
$routes->get('/produk', 'Produk::index');
$routes->get('/produk/detail/(:num)', 'Produk::detail/$1');
$routes->get('produk/search', 'Produk::search');
$routes->get('/order', 'Order::index');

