<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Migration para criação da tabela de Tipos de Imóveis
 * Armazena os tipos de imóveis disponíveis (Casa, Apartamento, Terreno, etc.)
 */
class CreateTiposImoveis extends Migration
{
    /**
     * Cria a tabela tipos_imoveis com os campos necessários
     * @return void
     */
    public function up()
    {
        $this->forge->addField([
            // Chave primária
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            // Nome do tipo de imóvel (ex: Casa, Apartamento, Terreno)
            'nome' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => false,
            ],
            // Descrição opcional do tipo de imóvel
            'descricao' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            // Data de criação do registro
            'created_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
            // Data da última atualização do registro
            'updated_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
        ]);

        // Define a chave primária
        $this->forge->addKey('id', true);
        // Adiciona índice único no nome para evitar tipos duplicados
        $this->forge->addUniqueKey('nome'); // apenas um índice único
        // Cria a tabela
        $this->forge->createTable('tipos_imoveis', true);
    }

    /**
     * Remove a tabela tipos_imoveis (rollback)
     * @return void
     */
    public function down()
    {
        $this->forge->dropTable('tipos_imoveis', true);
    }
}
