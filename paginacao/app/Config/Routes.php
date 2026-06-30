<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

//Aula dia 14/04
//rota para exibir o formulário de novo lanche
//$routes->get('admin/lanches/novo', 'LancheController::novo');

//rota para receber os dados do formulário
//$routes->post('admin/lanches/salvar', 'LancheController::salvar');

//rota para editar lanche
//$routes->get('admin/lanches/editar/(:num)', 'LancheController::editar/$1', ['filter' => 'admin:admin']);

//rota para excluir lanche
//$routes->get('admin/lanches/excluir/(:num)', 'LancheController::excluir/$1');

//Aula dia 28/04
//rota para cadastrar e login
$routes->get('cadastrar', 'UsuarioController::cadastrar');

//rota para salvar usuario
$routes->post('salvar_usuario', 'UsuarioController::salvarUsuario');

//rota para login
$routes->get('login', 'UsuarioController::login');

$routes->post('login', 'UsuarioController::autenticar');

$routes->get('logout', 'UsuarioController::logout');

// recuperação de senha
$routes->get('recuperar-senha', 'UsuarioController::recuperarSenha');
$routes->post('recuperar-senha', 'UsuarioController::enviarRecuperacao');

$routes->get('redefinir-senha/(:segment)', 'UsuarioController::abrirRedefinicao/$1');
$routes->post('redefinir-senha', 'UsuarioController::salvarNovaSenha');

$routes->get('erro/401', function () {
    return view('errors/html/error_401');
});

//1 -> global
//2 -> rota especifica 
//3 -> agrupamento de rotas

// Rota pública para visualizar produtos
$routes->get('admin/produtos', 'ProdutoController::index');

$routes->group('', ['filter'=>'admin:admin'], function($routes) {
    $routes->get('admin/produtos/excluir/(:num)', 'ProdutoController::excluir/$1');
    $routes->get('admin/produtos/novo', 'ProdutoController::novo');
    $routes->post('admin/produtos/salvar', 'ProdutoController::salvar');
    $routes->get('admin/produtos/editar/(:num)', 'ProdutoController::editar/$1');
});

//ESTOQUE
//retorna todos os produtos e seus estoques
$routes->get('estoque', 'EstoqueController::index');

//retorna o formulário para adicionar o estoque para o produto x
//o :num é o id do produto
$routes->get('estoque/adicionar/(:num)', 'EstoqueController::adicionar/$1');

//retorna o formulário para remover o estoque do produto x
$routes->get('estoque/remover/(:num)', 'EstoqueController::remover/$1');

//salvar o estoque do produto x
$routes->post('estoque/salvar', 'EstoqueController::salvar');

//retorna o histórico de movimentações de estoque do produto x
$routes->get('estoque/historico/(:num)', 'EstoqueController::historico/$1');

//Rotas de API
$routes->get('api/status', 'Api\ApiController::api_status');
$routes->get('api/produtos', 'Api\ApiController::get_produtos');
$routes->post('api/checkout', 'Api\ApiController::checkout');

// Parte 3 - Controle de usuários pelo Super Administrador
$routes->get('admin/usuarios', 'UsuarioAdminController::index');
$routes->get('admin/usuarios/novo', 'UsuarioAdminController::novo');
$routes->post('admin/usuarios/salvar', 'UsuarioAdminController::salvar');
$routes->get('admin/usuarios/editar/(:num)', 'UsuarioAdminController::editar/$1');
$routes->get('admin/usuarios/bloquear/(:num)', 'UsuarioAdminController::bloquear/$1');
$routes->get('admin/usuarios/desbloquear/(:num)', 'UsuarioAdminController::desbloquear/$1');

$routes->get('perfil', 'PerfilController::index');
$routes->post('perfil/salvar', 'PerfilController::salvar');

$routes->get('admin/consumo', 'PainelController::consumo');
$routes->get('admin/vendas', 'PainelController::vendas');



