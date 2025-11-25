<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LogModel;

/**
 * Controller para gerenciamento de Logs (Admin)
 * Permite visualizar todos os logs do sistema
 * Apenas administradores podem acessar estas funcionalidades
 */
class Logs extends BaseController
{
    /**
     * Lista todos os logs do sistema
     * @return string View com lista de logs
     */
    public function index()
    {
        $db = \Config\Database::connect();
        
        // Paginação
        $page = (int) ($this->request->getGet('page') ?? 1);
        $perPage = 20;
        $offset = ($page - 1) * $perPage;
        
        // Builder para contar total (sem JOIN para ser mais rápido)
        $countBuilder = $db->table('logs');
        $total = $countBuilder->countAllResults(false);
        
        // Builder para buscar dados com JOIN
        $builder = $db->table('logs');
        $builder->select('logs.*, usuarios.nome as usuario_nome, usuarios.email as usuario_email');
        $builder->join('usuarios', 'usuarios.id = logs.usuario_id', 'left');
        $builder->orderBy('logs.data_hora', 'DESC');
        $builder->limit($perPage, $offset);
        
        $data['logs'] = $builder->get()->getResultArray();
        
        // Configura o pager
        $pager = service('pager');
        $data['pager'] = $pager->store('default', $page, $perPage, $total);
        
        return view('admin/logs/index', $data);
    }
}

