<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Model para gerenciamento de Tipos de Imóveis
 * Responsável por todas as operações de banco de dados relacionadas a tipos de imóveis
 * Exemplos: Casa, Apartamento, Terreno, etc.
 */
class TipoImovelModel extends Model
{
    // Configuração da tabela e campos
    protected $table      = 'tipos_imoveis';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    
    // Campos permitidos para inserção/atualização (proteção contra mass assignment)
    protected $allowedFields = ['nome','descricao','created_at','updated_at'];
    
    // Configuração de timestamps automáticos
    protected $useTimestamps = true;
}
