<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->post('auth/login', 'AuthController::login');

$routes->get('auth/register', 'AuthController::register');

$routes->post('auth/saveRegister', 'AuthController::saveRegister');

$routes->get('auth/login', 'AuthController::login');

$routes->post('auth/verifyLogin', 'AuthController::verifyLogin');

$routes->get('auth/dashboard', 'AuthController::dashboard');

$routes->get('auth/logout', 'AuthController::logout');

$routes->group('api', ['filter' => 'tokenAuth'], function($routes) {
    $routes->get('users', 'UserController::index');
});