<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/tugas', 'Tugas::index');
$routes->get('/tugas', 'Tugas::index');
$routes->post('/tugas/simpan', 'Tugas::simpan');
$routes->post('/tugas/hapus/(:num)', 'Tugas::hapus/$1');