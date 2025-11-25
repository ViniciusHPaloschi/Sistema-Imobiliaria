<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Migration para criação da tabela de Usuários
 * Armazena informações de administradores e corretores do sistema
 */
class CreateUsuarios extends Migration
{
    /**
     * Cria a tabela usuarios com os campos necessários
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
            // Nome completo do usuário
            'nome' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => false,
            ],
            // Email do usuário (único, usado para login)
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 191,
                'null'       => false,
                // sem 'unique' aqui para evitar índice duplicado
            ],
            // Senha do usuário (armazenada com hash)
            'senha' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => false,
            ],
            // Tipo de usuário: admin ou corretor
            'tipo' => [
                'type'       => 'ENUM',
                'constraint' => ['admin', 'corretor'],
                'default'    => 'corretor',
                'null'       => false,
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
        // Adiciona índice único no email para garantir que não haja duplicatas
        $this->forge->addUniqueKey('email'); // mantém apenas esta unicidade
        // Cria a tabela
        $this->forge->createTable('usuarios', true);
    }

    /**
     * Remove a tabela usuarios (rollback)
     * @return void
     */
    public function down()
    {
        $this->forge->dropTable('usuarios', true);
    }
}
