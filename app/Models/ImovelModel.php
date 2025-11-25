<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Model para gerenciamento de Imóveis
 * Responsável por todas as operações de banco de dados relacionadas a imóveis
 */
class ImovelModel extends Model
{
    // Configuração da tabela e campos
    protected $table            = 'imoveis';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    
    // Campos permitidos para inserção/atualização (proteção contra mass assignment)
    protected $allowedFields    = [
        'titulo','descricao','preco_venda','preco_aluguel','finalidade','status',
        'dormitorios','banheiros','garagem','tipo_imovel_id','area_total','area_construida',
        'endereco','numero','complemento','caracteristicas','destaque','bairro_id','usuario_id',
        'created_at','updated_at'
    ];

    // Configuração de timestamps automáticos
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Faz o select para obter as informações dos imóveis e as informações relacionadas
     * Retorna uma query builder com joins para obter informações relacionadas
     * Junta tabelas de tipos, bairros e usuários para ter todos os dados necessários
     * @return \CodeIgniter\Database\BaseBuilder
     */
    public function baseQueryWithJoins() //método para fazer o select para obter as informações dos imóveis e as informações relacionadas
    {
        return $this->select([
                'imoveis.*',            // Seleciona todos os campos da tabela imoveis
                'tipos_imoveis.nome AS tipo_nome',           // Nome do tipo de imóvel
                'bairros.nome AS bairro_nome',               // Nome do bairro
                'bairros.cidade AS bairro_cidade',           // Cidade do bairro
                'bairros.estado AS bairro_estado',           // Estado do bairro
                'usuarios.nome AS usuario_nome',             // Nome do corretor responsável
                'usuarios.email AS usuario_email',           // Email do corretor responsável
            ])
            ->join('tipos_imoveis', 'tipos_imoveis.id = imoveis.tipo_imovel_id', 'left')
            ->join('bairros', 'bairros.id = imoveis.bairro_id', 'left')
            ->join('usuarios', 'usuarios.id = imoveis.usuario_id', 'left');
    }

    /**
     * Aplica filtros dinâmicos à query builder
     * Permite filtrar imóveis por diversos critérios
     * @param \CodeIgniter\Database\BaseBuilder $builder Query builder
     * @param array $filters Array com os filtros a serem aplicados
     * @return \CodeIgniter\Database\BaseBuilder
     */
    public function applyFilters($builder, array $filters) //método para aplicar os filtros dinâmicos à query builder
    {
        // Filtro por finalidade (venda/aluguel)
        if (!empty($filters['finalidade'])) {
            $builder->where('imoveis.finalidade', $filters['finalidade']);
        }
        
        // Filtro por status (vazio/ocupado)
        if (!empty($filters['status'])) {
            $builder->where('imoveis.status', $filters['status']);
        }
        
        // Filtro por tipo de imóvel
        if (!empty($filters['tipo_imovel_id'])) {
            $builder->where('imoveis.tipo_imovel_id', (int) $filters['tipo_imovel_id']);
        }
        
        // Filtro por bairro
        if (!empty($filters['bairro_id'])) {
            $builder->where('imoveis.bairro_id', (int) $filters['bairro_id']);
        }
        
        // Filtro de preço mínimo (considera tanto venda quanto aluguel)
        if (!empty($filters['preco_min'])) {
            $builder->groupStart()
                ->where('imoveis.preco_venda >=', (float) $filters['preco_min'])
                ->orWhere('imoveis.preco_aluguel >=', (float) $filters['preco_min'])
                ->groupEnd();
        }
        
        // Filtro de preço máximo (considera tanto venda quanto aluguel)
        if (!empty($filters['preco_max'])) {
            $builder->groupStart()
                ->where('imoveis.preco_venda <=', (float) $filters['preco_max'])
                ->orWhere('imoveis.preco_aluguel <=', (float) $filters['preco_max'])
                ->groupEnd();
        }
        
        // Busca textual (título ou descrição)
        if (!empty($filters['q'])) {
            $q = trim($filters['q']);
            $builder->groupStart()
                ->like('imoveis.titulo', $q)
                ->orLike('imoveis.descricao', $q)
                ->groupEnd();
        }
        
        // Filtro para imóveis em destaque
        if (!empty($filters['destaque'])) {
            $builder->where('imoveis.destaque', 1);
        }
        
        return $builder;
    }
}
