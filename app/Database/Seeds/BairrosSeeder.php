<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\BairroModel;

/**
 * Seeder para popular a tabela de Bairros
 * Cria bairros de exemplo de várias cidades brasileiras
 */
class BairrosSeeder extends Seeder
{
    /**
     * Executa o seed de bairros
     * Cria bairros de exemplo caso ainda não existam (verifica por nome e cidade)
     * @return void
     */
    public function run(): void
    {
        $model = new BairroModel();

        // Lista de bairros a serem criados (organizados por cidade)
        $bairros = [
            // São Paulo - SP
            ['nome' => 'Centro', 'cidade' => 'São Paulo', 'estado' => 'SP', 'cep' => '01000-000'],
            ['nome' => 'Jardins', 'cidade' => 'São Paulo', 'estado' => 'SP', 'cep' => '01400-000'],
            ['nome' => 'Moema', 'cidade' => 'São Paulo', 'estado' => 'SP', 'cep' => '04000-000'],
            ['nome' => 'Vila Madalena', 'cidade' => 'São Paulo', 'estado' => 'SP', 'cep' => '05400-000'],
            ['nome' => 'Pinheiros', 'cidade' => 'São Paulo', 'estado' => 'SP', 'cep' => '05400-000'],
            ['nome' => 'Itaim Bibi', 'cidade' => 'São Paulo', 'estado' => 'SP', 'cep' => '04500-000'],
            ['nome' => 'Brooklin', 'cidade' => 'São Paulo', 'estado' => 'SP', 'cep' => '04500-000'],
            ['nome' => 'Alphaville', 'cidade' => 'Barueri', 'estado' => 'SP', 'cep' => '06450-000'],
            
            // Rio de Janeiro - RJ
            ['nome' => 'Copacabana', 'cidade' => 'Rio de Janeiro', 'estado' => 'RJ', 'cep' => '22000-000'],
            ['nome' => 'Ipanema', 'cidade' => 'Rio de Janeiro', 'estado' => 'RJ', 'cep' => '22400-000'],
            ['nome' => 'Leblon', 'cidade' => 'Rio de Janeiro', 'estado' => 'RJ', 'cep' => '22430-000'],
            ['nome' => 'Barra da Tijuca', 'cidade' => 'Rio de Janeiro', 'estado' => 'RJ', 'cep' => '22700-000'],
            
            // Belo Horizonte - MG
            ['nome' => 'Savassi', 'cidade' => 'Belo Horizonte', 'estado' => 'MG', 'cep' => '30130-000'],
            ['nome' => 'Funcionários', 'cidade' => 'Belo Horizonte', 'estado' => 'MG', 'cep' => '30130-000'],
            ['nome' => 'Lourdes', 'cidade' => 'Belo Horizonte', 'estado' => 'MG', 'cep' => '30180-000'],
            
            // Curitiba - PR
            ['nome' => 'Centro', 'cidade' => 'Curitiba', 'estado' => 'PR', 'cep' => '80000-000'],
            ['nome' => 'Batel', 'cidade' => 'Curitiba', 'estado' => 'PR', 'cep' => '80420-000'],
            ['nome' => 'Água Verde', 'cidade' => 'Curitiba', 'estado' => 'PR', 'cep' => '80620-000'],
        ];

        // Insere cada bairro, verificando se já existe antes
        foreach ($bairros as $bairro) {
            // Verifica se já existe um bairro com este nome e cidade
            // (permite bairros com mesmo nome em cidades diferentes)
            $existe = $model->where('nome', $bairro['nome'])
                           ->where('cidade', $bairro['cidade'])
                           ->first();
            if (!$existe) {
                // Insere o bairro
                $model->insert($bairro);
            }
        }

        echo "Seed de Bairros executado com sucesso!\n";
    }
}
