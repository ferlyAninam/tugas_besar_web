<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('tentang', 'Tentang::index');

$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::store');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->post('logout', 'Auth::logout');

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('keluarga', 'Keluarga::index');
    $routes->get('keluarga/tambah', 'Keluarga::new');
    $routes->post('keluarga', 'Keluarga::create');
    $routes->get('keluarga/edit/(:num)', 'Keluarga::edit/$1');
    $routes->post('keluarga/update/(:num)', 'Keluarga::update/$1');
});

$routes->post('keluarga/delete/(:num)', 'Keluarga::delete/$1', ['filter' => 'admin']);