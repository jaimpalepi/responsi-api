<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->post('/registrasi', 'RegistrasiController::registrasi');
$routes->post('/login', 'LoginController::login');

$routes->group('komputer', function ($routes){
    $routes->post('/', 'KomputerController::create');
    $routes->get('/', 'KomputerController::list');
    $routes->get('(:segment)', 'KomputerController::detail/$1');
    $routes->put('(:segment)', 'KomputerController::ubah/$1');
    $routes->delete('(:segment)', 'KomputerController::hapus/$1');
});
