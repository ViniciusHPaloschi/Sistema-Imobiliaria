<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\TipoImovelModel;

/**
 * Seeder para popular a tabela de Tipos de Imóveis
 * Cria os tipos de imóveis mais comuns do mercado imobiliário
 */
class TiposImoveisSeeder extends Seeder
{
    /**
     * Executa o seed de tipos de imóveis
     * Cria tipos de exemplo caso ainda não existam (verifica por nome)
     * @return void
     */
    public function run(): void
    {
        $model = new TipoImovelModel();

        // Lista de tipos de imóveis a serem criados
        $tipos = [
            [
                'nome' => 'Casa',
                'descricao' => 'Casa residencial térrea ou com andares',
            ],
            [
                'nome' => 'Apartamento',
                'descricao' => 'Unidade residencial em edifício',
            ],
            [
                'nome' => 'Cobertura',
                'descricao' => 'Apartamento no último andar com área privativa',
            ],
            [
                'nome' => 'Casa de Condomínio',
                'descricao' => 'Casa dentro de condomínio fechado',
            ],
            [
                'nome' => 'Terreno',
                'descricao' => 'Lote terreno para construção',
            ],
            [
                'nome' => 'Sala Comercial',
                'descricao' => 'Espaço comercial para empresas',
            ],
            [
                'nome' => 'Loja',
                'descricao' => 'Estabelecimento comercial no térreo',
            ],
            [
                'nome' => 'Galpão',
                'descricao' => 'Área para armazenamento ou produção',
            ],
            [
                'nome' => 'Chácara',
                'descricao' => 'Propriedade rural para lazer ou produção',
            ],
            [
                'nome' => 'Sítio',
                'descricao' => 'Propriedade rural maior que chácara',
            ],
        ];

        // Insere cada tipo, verificando se já existe antes
        foreach ($tipos as $tipo) {
            // Verifica se já existe um tipo com este nome (campo único)
            $existe = $model->where('nome', $tipo['nome'])->first();
            if (!$existe) {
                // Insere o tipo
                $model->insert($tipo);
            }
        }

        echo "Seed de Tipos de Imóveis executado com sucesso!\n";
    }
}
