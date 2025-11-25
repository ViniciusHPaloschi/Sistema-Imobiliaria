<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Migration para criação da tabela de Imóveis
 * Tabela principal do sistema, armazena todas as informações dos imóveis cadastrados
 */
class CreateImoveis extends Migration
{
    /**
     * Cria a tabela imoveis com todos os campos necessários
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

            // Campos básicos do imóvel
            'titulo' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'null'       => false,
            ],
            'descricao' => [
                'type' => 'TEXT',
                'null' => true,
            ],

            // Campos de valores (preços)
            'preco_venda' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'null'       => true,
            ],
            'preco_aluguel' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'null'       => true,
            ],

            // Campos enum (valores pré-definidos)
            'finalidade' => [
                'type'       => 'ENUM',
                'constraint' => ['aluguel', 'venda'],
                'null'       => false,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['vazio', 'ocupado'],
                'null'       => false,
                'default'    => 'vazio',
            ],

            // Campos quantitativos (características físicas)
            'dormitorios' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'default'    => 0,
            ],
            'banheiros' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'default'    => 0,
            ],
            'garagem' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'default'    => 0,
            ],

            // Chave estrangeira: tipo de imóvel
            'tipo_imovel_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],

            // Campos de área (em m²)
            'area_total' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'null'       => true,
            ],
            'area_construida' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'null'       => true,
            ],

            // Campos de endereço
            'endereco' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'null'       => true,
            ],
            'numero' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
            ],
            'complemento' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],

            // Campo para características adicionais (livre)
            'caracteristicas' => [
                'type' => 'TEXT',
                'null' => true,
            ],

            // Campo de destaque (0 = não destacado, 1 = destacado)
            'destaque' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'null'       => false,
                'default'    => 0,
            ],

            // Chave estrangeira: bairro onde o imóvel está localizado
            'bairro_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],

            // Chave estrangeira: usuário responsável pelo imóvel (corretor)
            'usuario_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],

            // Timestamps automáticos
            'created_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
        ]);

        // Índices para melhorar performance nas consultas
        $this->forge->addKey('id', true);                    // Chave primária
        $this->forge->addKey('tipo_imovel_id');              // Índice para FK tipo_imovel_id
        $this->forge->addKey('bairro_id');                   // Índice para FK bairro_id
        $this->forge->addKey('usuario_id');                   // Índice para FK usuario_id

        // Chaves estrangeiras com regras de integridade referencial
        $this->forge->addForeignKey('tipo_imovel_id', 'tipos_imoveis', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('bairro_id', 'bairros', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('usuario_id', 'usuarios', 'id', 'CASCADE', 'RESTRICT');

        // Cria a tabela
        $this->forge->createTable('imoveis', true);
    }

    /**
     * Remove a tabela imoveis e suas foreign keys (rollback)
     * @return void
     */
    public function down()
    {
        // Remove as foreign keys antes de remover a tabela
        // Ajuste os nomes se o driver der nomes automáticos diferentes
        $this->forge->dropForeignKey('imoveis', 'imoveis_tipo_imovel_id_foreign');
        $this->forge->dropForeignKey('imoveis', 'imoveis_bairro_id_foreign');
        $this->forge->dropForeignKey('imoveis', 'imoveis_usuario_id_foreign');
        // Remove a tabela
        $this->forge->dropTable('imoveis', true);
    }
}
