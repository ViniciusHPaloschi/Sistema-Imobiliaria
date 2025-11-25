<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Model para gerenciamento de Logs
 * Responsável por todas as operações de banco de dados relacionadas a logs do sistema
 */
class LogModel extends Model
{
    // Configuração da tabela e campos
    protected $table            = 'logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    
    // Campos permitidos para inserção/atualização (proteção contra mass assignment)
    protected $allowedFields    = [
        'usuario_id',
        'acao',
        'data_hora'
    ];
    
    // Configuração de timestamps automáticos (desabilitado, pois usamos data_hora manual)
    protected $useTimestamps = false;

    /**
     * Registra uma nova ação no log
     * @param int|null $usuario_id ID do usuário que realizou a ação (null para ações do sistema)
     * @param string $acao Descrição da ação realizada
     * @return int|false ID do log criado ou false em caso de erro
     */
    public function registrarAcao(?int $usuario_id, string $acao) //registrarAcao é o nome da função que registra a ação que vem do helper log_helper.php no banco de dados
    {
        // Obtém o horário atual no timezone da aplicação (America/Sao_Paulo)
        $time = \CodeIgniter\I18n\Time::now('America/Sao_Paulo');
        
        $data = [
            'usuario_id' => $usuario_id,
            'acao'       => $acao,
            'data_hora'  => $time->format('Y-m-d H:i:s')
        ];
        
        return $this->insert($data);//insert insere os dados do log no banco de dados
    }

    /**
     * Retorna os logs de um usuário específico
     * @param int $usuario_id ID do usuário
     * @param int|null $limit Limite de registros
     * @param int|null $offset Offset para paginação
     * @return array Lista de logs do usuário
     */
    public function getLogsPorUsuario(int $usuario_id, ?int $limit = null, ?int $offset = null)
    {
        $builder = $this->where('usuario_id', $usuario_id)
                        ->orderBy('data_hora', 'DESC');
        
        if ($limit !== null) {
            $builder->limit($limit, $offset ?? 0);
        }
        
        return $builder->findAll();
    }

    /**
     * Retorna os logs por período
     * @param string $data_inicio Data de início (formato: Y-m-d H:i:s)
     * @param string $data_fim Data de fim (formato: Y-m-d H:i:s)
     * @return array Lista de logs no período
     */
    public function getLogsPorPeriodo(string $data_inicio, string $data_fim)
    {
        return $this->where('data_hora >=', $data_inicio)
                    ->where('data_hora <=', $data_fim)
                    ->orderBy('data_hora', 'DESC')
                    ->findAll();
    }

    /**
     * Retorna os logs por tipo de ação
     * @param string $acao Tipo de ação a buscar
     * @param int|null $limit Limite de registros
     * @return array Lista de logs da ação especificada
     */
    public function getLogsPorAcao(string $acao, ?int $limit = null)
    {
        $builder = $this->like('acao', $acao)
                        ->orderBy('data_hora', 'DESC');
        
        if ($limit !== null) {
            $builder->limit($limit);
        }
        
        return $builder->findAll();
    }
}

