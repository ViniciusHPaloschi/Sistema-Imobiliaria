<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Migration para criação da tabela de Fotos de Imóveis
 * Armazena informações sobre as fotos/imagens dos imóveis cadastrados
 */
class CreateFotosImoveis extends Migration
{
    /**
     * Cria a tabela fotos_imoveis com os campos necessários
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
            // Chave estrangeira: ID do imóvel a qual a foto pertence
            'imovel_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            // Nome do arquivo da foto
            'nome_arquivo' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => false,
            ],
            // Caminho onde o arquivo está armazenado no servidor
            'caminho' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => false,
            ],
            // Indica se a foto é a foto de capa do imóvel (0 = não, 1 = sim)
            'capa' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'null'       => false,
                'default'    => 0,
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

        // Índices para melhorar performance nas consultas
        $this->forge->addKey('id', true);                    // Chave primária
        $this->forge->addKey('imovel_id');                   // Índice para FK imovel_id
        $this->forge->addKey('capa');                        // Índice para buscar fotos de capa rapidamente

        // Chave estrangeira: ao deletar um imóvel, deleta suas fotos automaticamente
        $this->forge->addForeignKey('imovel_id', 'imoveis', 'id', 'CASCADE', 'CASCADE');

        // Cria a tabela
        $this->forge->createTable('fotos_imoveis', true);
    }

    /**
     * Remove a tabela fotos_imoveis e sua foreign key (rollback)
     * @return void
     */
    public function down()
    {
        // Remove a foreign key antes de remover a tabela
        $this->forge->dropForeignKey('fotos_imoveis', 'fotos_imoveis_imovel_id_foreign');
        // Remove a tabela
        $this->forge->dropTable('fotos_imoveis', true);
    }
}
