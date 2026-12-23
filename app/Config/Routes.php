
<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Beranda
$routes->get('/', 'Home::index');
$routes->get('beranda', 'Home::index');

// Login dan Logout
$routes->get('login', 'Auth::login');
$routes->post('proses-login', 'Auth::prosesLogin');
$routes->get('logout', 'Auth::logout');

// Tentang
$routes->get('tentang', 'Home::tentang');

// CRUD Dosen
$routes->get('dosen', 'Dosen::index');
$routes->get('dosen/create', 'Dosen::create');
$routes->post('dosen/store', 'Dosen::store');
$routes->get('dosen/edit/(:num)', 'Dosen::edit/$1');
$routes->post('dosen/update/(:num)', 'Dosen::update/$1');
$routes->post('dosen/delete/(:num)', 'Dosen::delete/$1');

// CRUD Mata Kuliah
$routes->get('mata-kuliah', 'MataKuliah::index');
$routes->get('mata-kuliah/create', 'MataKuliah::create');
$routes->post('mata-kuliah/store', 'MataKuliah::store');
$routes->get('mata-kuliah/edit/(:num)', 'MataKuliah::edit/$1');
$routes->post('mata-kuliah/update/(:num)', 'MataKuliah::update/$1');
$routes->post('mata-kuliah/delete/(:num)', 'MataKuliah::delete/$1');

// CRUD Mahasiswa (Dilindungi AuthFilter)
$routes->group('mahasiswa', ['filter' => 'auth'], function($routes) {

    $routes->get('/', 'Mahasiswa::index');
    $routes->get('create', 'Mahasiswa::create');
    $routes->post('store', 'Mahasiswa::store');
    $routes->get('edit/(:num)', 'Mahasiswa::edit/$1');
    $routes->post('update/(:num)', 'Mahasiswa::update/$1');
    $routes->post('delete/(:num)', 'Mahasiswa::delete/$1');

});
