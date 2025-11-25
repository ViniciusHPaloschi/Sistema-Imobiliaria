<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Migration para criação da tabela de Bairros
 * Armazena informações de bairros onde os imóveis estão localizados
 */
class CreateBairros extends Migration
{
    /**
     * Cria a tabela bairros com os campos necessários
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
            // Nome do bairro
            'nome' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => false,
            ],
            // Cidade onde o bairro está localizado
            'cidade' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],
            // Estado (UF) onde o bairro está localizado (2 caracteres: SP, RJ, etc.)
            'estado' => [
                'type'       => 'VARCHAR',
                'constraint' => 2,   // ajuste para 50 se quiser nome completo
                'null'       => false,
            ],
            // CEP do bairro (formato brasileiro com hífen: 00000-000)
            'cep' => [
                'type'       => 'VARCHAR',
                'constraint' => 9,   // formato brasileiro com hífen: 00000-000
                'null'       => true,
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
        // Adiciona índice único no nome (será removido na migration FixBairrosNomeUnico)
        $this->forge->addUniqueKey('nome');
        // Cria a tabela
        $this->forge->createTable('bairros', true);
    }

    /**
     * Remove a tabela bairros (rollback)
     * @return void
     */
    public function down()
    {
        $this->forge->dropTable('bairros', true);
    }
}
