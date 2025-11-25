<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Model para gerenciamento de Usuários
 * Responsável por todas as operações de banco de dados relacionadas a usuários
 * Inclui hooks para hash automático de senhas
 */
class UsuarioModel extends Model
{
    // Configuração da tabela e campos
    protected $table      = 'usuarios';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    
    // Campos permitidos para inserção/atualização (proteção contra mass assignment)
    protected $allowedFields = ['nome','email','senha','tipo','created_at','updated_at'];
    
    // Configuração de timestamps automáticos
    protected $useTimestamps = true;

    // Hooks que executam antes de inserir ou atualizar para fazer hash da senha
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    /**
     * Faz hash automático da senha antes de salvar no banco
     * Executa automaticamente antes de inserir ou atualizar um usuário
     * Se a senha estiver vazia (no caso de atualização sem alterar senha), não altera
     * @param array $data Dados que estão sendo inseridos/atualizados
     * @return array Dados com a senha hasheada (se fornecida)
     */
    protected function hashPassword(array $data)
    {
        // Só faz hash se uma nova senha foi fornecida pois se não for fornecida, a senha permanece a mesma
        if (!empty($data['data']['senha'])) {
            $data['data']['senha'] = password_hash($data['data']['senha'], PASSWORD_DEFAULT);
        }
        return $data;
    }
}
