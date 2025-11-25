<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Migration para criação da tabela de Logs
 * Armazena registros de ações realizadas pelos usuários no sistema
 */
class CreateLogs extends Migration
{
    /**
     * Cria a tabela logs com os campos necessários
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
            // ID do usuário que realizou a ação (pode ser null para ações do sistema)
            'usuario_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            // Descrição da ação realizada (ex: login, cadastro imovel1, etc.)
            'acao' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => false,
            ],
            // Data e hora em que a ação foi realizada
            'data_hora' => [
                'type'    => 'DATETIME',
                'null'    => false,
            ],
        ]);

        // Define a chave primária
        $this->forge->addKey('id', true);
        // Adiciona índice no usuario_id para melhor performance em consultas
        $this->forge->addKey('usuario_id');
        // Adiciona índice na data_hora para consultas por período
        $this->forge->addKey('data_hora');
        
        // Adiciona chave estrangeira para usuario_id (opcional, mas recomendado)
        $this->forge->addForeignKey('usuario_id', 'usuarios', 'id', 'CASCADE', 'SET NULL');
        
        // Cria a tabela
        $this->forge->createTable('logs', true);
    }

    /**
     * Remove a tabela logs (rollback)
     * @return void
     */
    public function down()
    {
        $this->forge->dropTable('logs', true);
    }
}

