<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Tela principal da cozinha
$routes->get('/', 'CozinhaController::pedidos');

// Lista de pedidos
$routes->get('cozinha/pedidos', 'CozinhaController::pedidos');

// Detalhes de um pedido
$routes->get('cozinha/pedidos', 'CozinhaController::pedidos');
$routes->get('cozinha/pedido/(:num)', 'CozinhaController::detalhes/$1');

// Ações do pedido
$routes->post('cozinha/pedido/cancelar/(:num)', 'CozinhaController::cancelar/$1');
$routes->post('cozinha/pedido/finalizar/(:num)', 'CozinhaController::finalizar/$1');
$routes->get('cozinha/pedido/status/(:num)/(:segment)', 'CozinhaController::alterarStatus/$1/$2');
