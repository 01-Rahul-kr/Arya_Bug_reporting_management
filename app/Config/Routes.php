<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'AuthController::index');
// Authentication Routes

$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::store');   
$routes->get('/login', 'AuthController::index');
$routes->post('/login', 'AuthController::login');
$routes->get('/logout', 'AuthController::logout');     

$routes->get('/tester/dashboard', 'TesterController::dashboard');


$routes->get('/developer/dashboard', 'DeveloperController::dashboard');


$routes->get('/lead/dashboard', 'LeadController::dashboard');

