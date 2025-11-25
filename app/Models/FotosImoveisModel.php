<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Model para gerenciamento de Fotos de Imóveis
 * Responsável por todas as operações de banco de dados relacionadas a fotos de imóveis
 */
class FotosImoveisModel extends Model
{
    // Configuração da tabela e campos
    protected $table            = 'fotos_imoveis';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $protectFields    = true;
    
    // Campos permitidos para inserção/atualização (proteção contra mass assignment)
    protected $allowedFields    = [
        'imovel_id','caminho','nome_arquivo','capa','ordem','created_at','updated_at'
    ];

    // Configuração de timestamps automáticos
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Busca a foto de capa de um imóvel específico
     * Retorna a primeira foto marcada como capa, ou a primeira foto se não houver capa
     * @param int $imovelId ID do imóvel
     * @return array|null Dados da foto de capa ou null se não houver fotos
     */
    public function getCapaByImovel($imovelId)
    {
        return $this->where('imovel_id', (int)$imovelId)
            ->orderBy('capa', 'DESC')  // Fotos marcadas como capa primeiro
            ->orderBy('id', 'ASC')      // Depois ordena por ID (mais antiga primeiro)
            ->first();
    }

    /**
     * Busca todas as fotos de um imóvel (galeria completa)
     * Retorna todas as fotos ordenadas por capa primeiro, depois por ID
     * @param int $imovelId ID do imóvel
     * @return array Array com todas as fotos do imóvel
     */
    public function getGaleriaByImovel($imovelId)
    {
        return $this->where('imovel_id', (int)$imovelId)
            ->orderBy('capa', 'DESC')  // Fotos marcadas como capa primeiro
            ->orderBy('id', 'ASC')      // Depois ordena por ID (mais antiga primeiro)
            ->findAll();
    }
}
