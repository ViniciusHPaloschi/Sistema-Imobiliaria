<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Migration para corrigir índice único na tabela de Bairros
 * Remove a unicidade do campo 'nome' para permitir bairros com mesmo nome em cidades diferentes
 */
class DropUniqueNomeFromBairros extends Migration
{
    /**
     * Remove o índice único do campo 'nome' na tabela bairros
     * Isso permite ter bairros com mesmo nome em cidades diferentes
     * @return void
     */
    public function up()
    {
        // Remove o índice UNIQUE 'nome' em bairros.nome
        $this->forge->dropKey('bairros', 'nome');
    }

    /**
     * Restaura o índice único se necessário fazer rollback
     * @return void
     */
    public function down()
    {
        // Restaura a unicidade, se precisar reverter
        $this->forge->addUniqueKey('nome');
        $this->forge->processIndexes('bairros');
    }
}
