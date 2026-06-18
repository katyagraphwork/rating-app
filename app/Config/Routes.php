<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->match(['post', 'options'], 'OAuthController/Authorize', 'OAuthController::Authorize');