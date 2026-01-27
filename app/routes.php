<?php

use Core\Router;

/** @var Router $router */

$router->get('/login', 'AuthController@loginForm');
$router->post('/login', 'AuthController@login');

$router->get('/logout', 'AuthController@logout', ['admin','pengelola','teknisi','pegawai']);

$router->get('/dashboard', 'DashboardController@index', [
    'admin', 'pengelola', 'teknisi'
]);
