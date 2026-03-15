<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/profile', 'Home::profile');
$routes->get('/settings', 'Home::view_settings');
$routes->post('/profile/upload/(:num)', 'Home::updateProfile/$1');
$routes->get('/home/detail/(:num)', 'Home::detail/$1');
$routes->get('/produk', 'Produk::index');
$routes->get('/produk/detail/(:num)', 'Produk::detail/$1');
$routes->get('produk/search', 'Produk::search');
$routes->get('/order', 'Order::index');
$routes->get('/cart', 'Cart::index');
$routes->post('/cart/add', 'Cart::add');
$routes->get('/cart/remove/(:any)', 'Cart::remove/$1');
$routes->post('cart/remove/(:num)', 'CartController::remove/$1');
$routes->post('order/saveOrder', 'Order::saveOrder');
$routes->get('/order/detail/(:num)', 'Order::detail/$1');


//route cancel order
$routes->post('order/cancel/(:num)', 'Order::cancel/$1');
$routes->get('/order', 'Order::index');

//route untuk kuantitas
$routes->post('cart/updateQty', 'Cart::updateQty');

// Dashboard Admin
$routes->get('admin', 'Admin::dashboard');
$routes->get('/admin/login', 'AdminAuth::login');
$routes->post('/admin/dologin', 'AdminAuth::doLogin');
$routes->get('admin/dashboard', 'Admin::dashboard');
$routes->get('/admin/daftarUser', 'Admin::daftarUser');
$routes->get('admin/daftarUser/edit/(:num)', 'Admin::editUser/$1');
$routes->post('admin/users/update/(:num)', 'Admin::updateUser/$1');
$routes->get('admin/daftarUser/delete/(:num)', 'Admin::deleteUser/$1');
$routes->get('/admin/daftarBarang', 'Admin::daftarBarang');
$routes->get('admin/editBarang/(:num)', 'Admin::editBarang/$1');
$routes->post('admin/updateBarang/(:num)', 'Admin::updateBarang/$1');
$routes->get('admin/hapusBarang/(:num)', 'Admin::hapusBarang/$1'); 
$routes->get('admin/order', 'Admin::order');
$routes->get('admin/hapusOrder/(:num)', 'Admin::hapusOrder/$1');
$routes->post('order/saveOrder', 'Order::saveOrder');
$routes->get('/admin/transaksi', 'Admin::transaksi');
$routes->get('admin/tambahBarang', 'Admin::tambahBarang');
$routes->post('admin/simpanBarang', 'Admin::simpanBarang');