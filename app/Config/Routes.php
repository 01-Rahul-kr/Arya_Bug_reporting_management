<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'AuthController::index');
// Authentication Routes

$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::store');   
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::authenticate');
$routes->get('/logout', 'AuthController::logout');     

$routes->get('/tester/dashboard', 'TesterController::dashboard');
$routes->get('/tester/reports', 'TesterController::reports');
$routes->get('/tester/reports/(:num)/edit', 'TesterController::editReport/$1');
$routes->post('/tester/reports/(:num)/update', 'TesterController::updateReport/$1');
$routes->post('/tester/reports/(:num)/delete', 'TesterController::deleteReport/$1');
$routes->post('/report_defect', 'TesterController::storeDefect');


$routes->get('/developer/dashboard', 'DeveloperController::dashboard');
$routes->post('/developer/update-defect-status', 'DeveloperController::updateDefectStatus');


$routes->get('/lead/dashboard', 'LeadController::dashboard');
$routes->post('/lead/assign-defect', 'LeadController::assignDefect');
$routes->post('/lead/reopen-defect', 'LeadController::reopenDefect');
$routes->post('/lead/close-defect', 'LeadController::closeDefect');

