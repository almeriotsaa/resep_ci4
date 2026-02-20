<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/recipes', 'RecipeController::index');
$routes->get('/recipes/detail/(:num)', 'RecipeController::detail/$1');
$routes->get('/recipes/create', 'RecipeController::create');
$routes->post('/recipes/store', 'RecipeController::store');
$routes->get('/recipes/edit/(:num)', 'RecipeController::edit/$1');
$routes->post('/recipes/update/(:num)', 'RecipeController::update/$1');
$routes->get('/recipes/delete/(:num)', 'RecipeController::delete/$1');
