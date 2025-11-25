<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Model para gerenciamento de Bairros
 * Responsável por todas as operações de banco de dados relacionadas a bairros
 */
class BairroModel extends Model
{
    // Configuração da tabela e campos
    protected $table      = 'bairros';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    
    // Campos permitidos para inserção/atualização (proteção contra mass assignment)
    protected $allowedFields = ['nome','cidade','estado','cep','created_at','updated_at'];
    
    // Configuração de timestamps automáticos
    protected $useTimestamps = true;
}
