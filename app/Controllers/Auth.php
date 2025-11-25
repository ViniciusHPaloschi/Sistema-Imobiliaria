<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UsuarioModel;

/**
 * Controller de Autenticação
 * Gerencia o login e logout de usuários no sistema
 */
class Auth extends BaseController
{
    /**
     * Exibe a página de login
     * @return string View da página de login
     */
    public function login()
    {
        return view('auth/login');
    }

    /**
     * Processa o login do usuário
     * Valida credenciais e cria a sessão do usuário
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function doLogin()
    {
        // Obtém email e senha do formulário
        $email = trim((string) $this->request->getPost('email'));
        $senha = (string) $this->request->getPost('senha');

        // Busca o usuário no banco de dados pelo email
        $user = (new UsuarioModel())
            ->where('email', $email)
            ->first();

        // Verifica se o usuário existe e se a senha está correta
        if (!$user || !password_verify($senha, (string)($user['senha'] ?? ''))) {
            return redirect()->back()->with('error', 'Credenciais inválidas.');
        }

        // Cria a sessão do usuário com suas informações
        session()->set([
            'user_id'   => (int)$user['id'],
            'user_nome' => (string)$user['nome'],
            'user_tipo' => (string)$user['tipo'],
            'logged_in' => true,
        ]);

        // Registra o login no log do sistema
        registrar_log('login', (int)$user['id']);

        // Redireciona conforme o perfil do usuário (corretor ou admin)
        $preferred = $user['tipo'] === 'corretor' ? site_url('corretor/imoveis') : site_url('admin/imoveis'); //se o usuario for corretor, redireciona para a página de imóveis do corretor, se for admin, redireciona para a página de imóveis do admin
        $redirect = session()->getFlashdata('redirect_after_login') ?: $preferred;
        return redirect()->to($redirect);
    }

    /**
     * Realiza o logout do usuário
     * Destroi a sessão e redireciona para a página inicial
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function logout()
    {
        // Registra o logout no log do sistema (antes de destruir a sessão)
        $userId = session()->get('user_id');
        if ($userId) {
            registrar_log('logout', (int)$userId);
        }
        
        session()->destroy();
        return redirect()->to(site_url('/'));
    }
}


