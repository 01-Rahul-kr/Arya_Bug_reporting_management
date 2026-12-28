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
$routes->get('/tester/reports/(:num)', 'TesterController::viewReport/$1');
$routes->get('/tester/reports/(:num)/edit', 'TesterController::editReport/$1');
$routes->post('/tester/reports/(:num)/update', 'TesterController::updateReport/$1');
$routes->post('/tester/reports/(:num)/delete', 'TesterController::deleteReport/$1');
$routes->post('/report_defect', 'TesterController::storeDefect');


$routes->get('/developer/dashboard', 'DeveloperController::dashboard');
$routes->get('/developer/bugs/(:num)', 'DeveloperController::viewDefect/$1');
$routes->post('/developer/update-defect-status', 'DeveloperController::updateDefectStatus');


$routes->get('/lead/dashboard', 'LeadController::dashboard');
$routes->get('/lead/bugs/(:num)', 'LeadController::viewDefect/$1');
$routes->post('/lead/assign-defect', 'LeadController::assignDefect');
$routes->post('/lead/reopen-defect', 'LeadController::reopenDefect');
$routes->post('/lead/close-defect', 'LeadController::closeDefect');

$routes->get('auth/google', 'GoogleAuth::login');

$routes->get('auth/google/callback', 'GoogleAuth::callback');


$routes->get('auth/google/register','GoogleAuth::register');

$routes->post('auth/google/register','GoogleAuth::store');

$routes->get(
    'auth/google/link','GoogleAuth::link'
);

$routes->post(
    'auth/google/link',
    'GoogleAuth::linkAccount'
);

$routes->get('auth/facebook', 'FacebookAuth::login');
$routes->get('auth/facebook/callback', 'FacebookAuth::callback');
$routes->get('auth/facebook/register', 'FacebookAuth::register');
$routes->post('auth/facebook/register', 'FacebookAuth::store');
$routes->get('auth/facebook/link', 'FacebookAuth::link');
$routes->post('auth/facebook/link', 'FacebookAuth::linkAccount');