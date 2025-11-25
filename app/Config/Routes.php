<?php

use CodeIgniter\Router\RouteCollection;

/**
 * Arquivo de Configuração de Rotas
 * Define todas as rotas da aplicação e seus respectivos controllers
 * @var RouteCollection $routes
 */

// Rota inicial: página home mostra a listagem pública de imóveis
$routes->get('/', 'ImoveisPublico::index');   // home vai para a listagem pública

// ========================================
// ROTAS ADMINISTRATIVAS
// ========================================

// Rotas para CRUD de Tipos de Imóveis (acessível por admin e corretor)
$routes->group('admin', ['filter' => 'auth:admin,corretor'], static function($routes) {
    $routes->get('tipos', 'Admin\Tipos::index');
    $routes->get('tipos/create', 'Admin\Tipos::create');
    $routes->post('tipos', 'Admin\Tipos::store');
    $routes->get('tipos/(:num)/edit', 'Admin\Tipos::edit/$1');
    $routes->post('tipos/(:num)', 'Admin\Tipos::update/$1');
    $routes->post('tipos/(:num)/delete', 'Admin\Tipos::delete/$1');
});

// Rotas para CRUD de Bairros (apenas admin)
$routes->group('admin', ['filter' => 'auth:admin'], static function($routes) {
    $routes->get('bairros', 'Admin\Bairros::index');
    $routes->get('bairros/create', 'Admin\Bairros::create');
    $routes->post('bairros', 'Admin\Bairros::store');
    $routes->get('bairros/(:num)/edit', 'Admin\Bairros::edit/$1');
    $routes->post('bairros/(:num)', 'Admin\Bairros::update/$1');
    $routes->post('bairros/(:num)/delete', 'Admin\Bairros::delete/$1');
});

// Rotas para CRUD de Imóveis (apenas admin)
$routes->group('admin', ['filter' => 'auth:admin'], static function($routes) {
    // ... tipos, bairros
    $routes->get('imoveis', 'Admin\\Imoveis::index');
    $routes->get('imoveis/create', 'Admin\\Imoveis::create');
    $routes->post('imoveis', 'Admin\\Imoveis::store');
    $routes->get('imoveis/(:num)/edit', 'Admin\\Imoveis::edit/$1');//quando o usuario clica no botão editar, o id é passado na URL
    $routes->post('imoveis/(:num)', 'Admin\\Imoveis::update/$1');//quando o usuario envia o formulário de edição, os dados são enviados para o controller
    $routes->post('imoveis/(:num)/delete', 'Admin\\Imoveis::delete/$1');
});

// Rotas para CRUD de Usuários (apenas admin)
$routes->group('admin', ['filter' => 'auth:admin'], static function($routes) {
    $routes->get('usuarios', 'Admin\\Usuarios::index');
    $routes->get('usuarios/create', 'Admin\\Usuarios::create');
    $routes->post('usuarios', 'Admin\\Usuarios::store');
    $routes->get('usuarios/(:num)/edit', 'Admin\\Usuarios::edit/$1');
    $routes->post('usuarios/(:num)', 'Admin\\Usuarios::update/$1');
    $routes->post('usuarios/(:num)/delete', 'Admin\\Usuarios::delete/$1');
});

// Rotas para visualização de Logs (apenas admin)
$routes->group('admin', ['filter' => 'auth:admin'], static function($routes) {
    $routes->get('logs', 'Admin\\Logs::index');
});

// Rotas para CRUD de Fotos de Imóveis (apenas admin)
$routes->group('admin', ['filter' => 'auth:admin'], static function($routes) {
    $routes->get('imoveis/(:num)/fotos', 'Admin\\Fotos::index/$1');           // Lista fotos
    $routes->post('imoveis/(:num)/fotos', 'Admin\\Fotos::store/$1');          // Upload de fotos
    $routes->post('imoveis/(:num)/fotos/(:num)/capa', 'Admin\\Fotos::setCapa/$1/$2');  // Define foto como capa
    $routes->post('imoveis/(:num)/fotos/(:num)/delete', 'Admin\\Fotos::delete/$1/$2'); // Remove foto
});

// ========================================
// ROTAS PARA CORRETORES
// ========================================

// Rotas para Corretores (espelha funcionalidades de admin, mas com escopo aplicado no controller)
// Corretor só pode gerenciar seus próprios imóveis
$routes->group('corretor', ['filter' => 'auth:corretor'], static function($routes) {
    // CRUD de Imóveis (corretor)
    $routes->get('imoveis', 'Corretor\\Imoveis::index');
    $routes->get('imoveis/create', 'Corretor\\Imoveis::create');
    $routes->post('imoveis', 'Corretor\\Imoveis::store');
    $routes->get('imoveis/(:num)/edit', 'Corretor\\Imoveis::edit/$1');
    $routes->post('imoveis/(:num)', 'Corretor\\Imoveis::update/$1');
    $routes->post('imoveis/(:num)/delete', 'Corretor\\Imoveis::delete/$1');
    
    // CRUD de Fotos de Imóveis (corretor)
    $routes->get('imoveis/(:num)/fotos', 'Corretor\\Fotos::index/$1');           // Lista fotos
    $routes->post('imoveis/(:num)/fotos', 'Corretor\\Fotos::store/$1');          // Upload de fotos
    $routes->post('imoveis/(:num)/fotos/(:num)/capa', 'Corretor\\Fotos::setCapa/$1/$2');  // Define foto como capa
    $routes->post('imoveis/(:num)/fotos/(:num)/delete', 'Corretor\\Fotos::delete/$1/$2'); // Remove foto
});

// ========================================
// ROTAS PÚBLICAS
// ========================================

// Rotas para visualização pública de imóveis (sem autenticação necessária)
$routes->get('imoveis', 'ImoveisPublico::index');        // Listagem pública de imóveis
$routes->get('imovel/(:num)', 'ImoveisPublico::show/$1'); // Detalhes de um imóvel específico

// ========================================
// ROTAS DE AUTENTICAÇÃO
// ========================================

// Rotas para login e logout (públicas)
$routes->get('login', 'Auth::login');     // Exibe formulário de login
$routes->post('login', 'Auth::doLogin');   // Processa o login
$routes->get('logout', 'Auth::logout');    // Realiza logout
