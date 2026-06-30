<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Página inicial do sistema de pedidos
$routes->get('/', 'ClienteController::selecionarTotem');

// Telas do cliente para criação de pedido
$routes->get('/', 'ClienteController::selecionarTotem');
$routes->get('inicio', 'ClienteController::inicio');

$routes->get('pedido/produtos', 'ClienteController::produtos');
$routes->get('pedido/carrinho', 'ClienteController::carrinho');
$routes->get('pedido/nota/(:num)', 'ClienteController::nota/$1');
$routes->get('pedido/acompanhar/(:num)', 'ClienteController::acompanhar/$1');

// API do sistema de pedidos do cliente
$routes->get('api/status', 'Api\ApiController::api_status');
$routes->get('api/produtos', 'Api\ApiController::get_produtos');
$routes->post('api/checkout', 'Api\ApiController::checkout');
$routes->get('api/pedido/(:num)', 'Api\ApiController::get_pedido/$1');

$routes->get('api/totens', 'Api\ApiController::listar_totens');
$routes->post('api/totens', 'Api\ApiController::adicionar_totem');