<?php

/**
 * Helper para registro de logs no sistema
 * 
 * Facilita o registro automático de ações dos usuários no sistema
 */

if (!function_exists('registrar_log')) {
    /**
     * Registra uma ação no log do sistema
     * 
     * @param string $acao Descrição da ação realizada (ex: "login", "cadastro imovel1", "atualizacao imovel5")
     * as descrições das ações são definidas ao longo do código do sistema em cada função
     * @param int|null $usuario_id ID do usuário que realizou a ação (null para ações do sistema)
     * @return int|false ID do log criado ou false em caso de erro
     */
    function registrar_log(string $acao, ?int $usuario_id = null)
    {
        // Se não foi informado o usuario_id, tenta obter da sessão
        if ($usuario_id === null) {
            $session = \Config\Services::session();
            $usuario_id = $session->get('user_id');
            $usuario_id = $usuario_id ? (int)$usuario_id : null;
        }

        // Carrega o model de logs
        $logModel = new \App\Models\LogModel();
        
        // Registra a ação
        return $logModel->registrarAcao($usuario_id, $acao);//essa função está no LogModel
    }
}
//essa função pega as informações necessárias para registrar o log no banco de dados como a ação e o usuario_id, e usa a função registrarAcao do model LogModel para registrar o log no banco de dados
