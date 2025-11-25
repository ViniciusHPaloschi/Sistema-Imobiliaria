<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

/**
 * Filtro de Autenticação (AuthFilter)
 * 
 * Filtro que verifica se o usuário está autenticado antes de acessar rotas protegidas.
 * Também verifica se o tipo de usuário (admin/corretor) tem permissão para acessar a rota.
 * 
 * Uso nas rotas:
 *   ['filter' => 'auth']              - Apenas verifica se está logado
 *   ['filter' => 'auth:admin']        - Verifica se está logado E é admin
 *   ['filter' => 'auth:corretor']     - Verifica se está logado E é corretor
 *   ['filter' => 'auth:admin,corretor'] - Verifica se está logado E é admin OU corretor
 */
class AuthFilter implements FilterInterface
{
    /**
     * Executa antes da requisição ser processada
     * Verifica autenticação e permissões do usuário
     * 
     * @param RequestInterface $request Objeto da requisição HTTP
     * @param mixed $arguments Argumentos passados no filtro (tipos de usuário permitidos)
     * @return \CodeIgniter\HTTP\RedirectResponse|null Retorna redirect se acesso negado, null se permitido
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // Obtém informações do usuário da sessão
        $userId   = $session->get('user_id');
        $userTipo = $session->get('user_tipo'); // 'admin' | 'corretor'

        // Verifica se o usuário está logado
        if (!$userId) {
            // Redireciona para login, salvando a URL atual para retornar após login
            return redirect()->to(site_url('login'))
                ->with('redirect_after_login', current_url());
        }

        // Se foram especificados tipos de usuário permitidos, verifica se o usuário tem permissão
        if (!empty($arguments)) {
            // Converte argumentos para array e normaliza para lowercase
            $allowed = array_map('strtolower', (array)$arguments);
            
            // Verifica se o tipo do usuário está na lista de tipos permitidos
            if ($userTipo && !in_array(strtolower((string) $userTipo), $allowed, true)) {
                // Usuário não tem permissão para acessar esta rota
                return redirect()->to(site_url('/'))
                    ->with('error', 'Acesso negado.');
            }
        }

        // Usuário autenticado e com permissão - permite continuar
        return null;
    }

    /**
     * Executa após a requisição ser processada
     * Não utilizado neste filtro
     * 
     * @param RequestInterface $request Objeto da requisição HTTP
     * @param ResponseInterface $response Objeto da resposta HTTP
     * @param mixed $arguments Argumentos passados no filtro
     * @return void
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Nada aqui - este filtro não precisa fazer nada após a requisição
    }
}
