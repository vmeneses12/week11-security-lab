<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Route to show the form
$routes->get('securitylab', 'SecurityLab::index');

// Route to handle the form submission
$routes->post('securitylab/submit', 'SecurityLab::submit');