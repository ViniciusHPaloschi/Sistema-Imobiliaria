<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\ImovelModel;
use App\Models\UsuarioModel;
use App\Models\TipoImovelModel;
use App\Models\BairroModel;

/**
 * Seeder para popular a tabela de Imóveis
 * Cria imóveis de exemplo associados a corretores
 * 
 * IMPORTANTE: Este seeder depende dos seeders anteriores:
 * - UsuariosSeeder (precisa dos corretores)
 * - TiposImoveisSeeder (precisa dos tipos de imóveis)
 * - BairrosSeeder (precisa dos bairros)
 */
class ImoveisSeeder extends Seeder
{
    /**
     * Executa o seed de imóveis
     * Cria imóveis de exemplo caso ainda não existam (verifica por título)
     * @return void
     */
    public function run(): void
    {
        // Instancia os models necessários
        $imovelModel = new ImovelModel();
        $usuarioModel = new UsuarioModel();
        $tipoModel = new TipoImovelModel();
        $bairroModel = new BairroModel();

        // Busca IDs necessários de corretores, tipos e bairros
        // Estes devem ter sido criados pelos seeders anteriores
        $corretor1 = $usuarioModel->where('email', 'joao@imobiliaria.com')->first();
        $corretor2 = $usuarioModel->where('email', 'maria@imobiliaria.com')->first();
        $corretor3 = $usuarioModel->where('email', 'carlos@imobiliaria.com')->first();

        $casa = $tipoModel->where('nome', 'Casa')->first();
        $apto = $tipoModel->where('nome', 'Apartamento')->first();
        $terreno = $tipoModel->where('nome', 'Terreno')->first();

        $sp_centro = $bairroModel->where('nome', 'Centro')->where('cidade', 'São Paulo')->first();
        $sp_jardins = $bairroModel->where('nome', 'Jardins')->where('cidade', 'São Paulo')->first();
        $sp_moema = $bairroModel->where('nome', 'Moema')->where('cidade', 'São Paulo')->first();
        $rj_copa = $bairroModel->where('nome', 'Copacabana')->first();
        $bh_savassi = $bairroModel->where('nome', 'Savassi')->first();

        // Verifica se as dependências foram criadas
        if (!$corretor1 || !$casa || !$apto || !$sp_centro) {
            echo "Atenção: Execute primeiro os seeders de Usuários, Tipos e Bairros!\n";
            return;
        }

        // Lista de imóveis de exemplo a serem criados
        $imoveis = [
            [
                'titulo' => 'Casa térrea com piscina em Moema',
                'descricao' => 'Linda casa térrea com 3 quartos, 2 banheiros, sala ampla, cozinha planejada, área de serviço, garagem para 2 carros e piscina. Localizada em região nobre.',
                'finalidade' => 'venda',
                'status' => 'vazio',
                'preco_venda' => 850000.00,
                'preco_aluguel' => null,
                'dormitorios' => 3,
                'banheiros' => 2,
                'garagem' => 2,
                'area_total' => 350.00,
                'area_construida' => 180.00,
                'endereco' => 'Rua das Flores',
                'numero' => '123',
                'complemento' => '',
                'caracteristicas' => 'Piscina, área gourmet, jardim',
                'destaque' => 1,
                'tipo_imovel_id' => $casa['id'],
                'bairro_id' => $sp_moema ? $sp_moema['id'] : $sp_centro['id'],
                'usuario_id' => $corretor1['id'],
            ],
            [
                'titulo' => 'Apartamento 2 quartos - Jardins',
                'descricao' => 'Apartamento moderno, 2 quartos (sendo 1 suite), sala, cozinha integrada, varanda, 2 vagas na garagem. Prédio com portaria 24h, academia e piscina.',
                'finalidade' => 'aluguel',
                'status' => 'vazio',
                'preco_venda' => null,
                'preco_aluguel' => 3500.00,
                'dormitorios' => 2,
                'banheiros' => 2,
                'garagem' => 2,
                'area_total' => 85.00,
                'area_construida' => 75.00,
                'endereco' => 'Av. Paulista',
                'numero' => '1000',
                'complemento' => 'Apto 101',
                'caracteristicas' => 'Portaria 24h, academia, piscina, salão de festas',
                'destaque' => 1,
                'tipo_imovel_id' => $apto['id'],
                'bairro_id' => $sp_jardins ? $sp_jardins['id'] : $sp_centro['id'],
                'usuario_id' => $corretor2['id'],
            ],
            [
                'titulo' => 'Cobertura duplex com varanda gourmet',
                'descricao' => 'Espetacular cobertura duplex com 4 suítes, lavabo, sala ampla, cozinha gourmet, área de serviço completa, varanda com churrasqueira e 3 vagas na garagem. Vista panorâmica.',
                'finalidade' => 'venda',
                'status' => 'ocupado',
                'preco_venda' => 2500000.00,
                'preco_aluguel' => null,
                'dormitorios' => 4,
                'banheiros' => 5,
                'garagem' => 3,
                'area_total' => 280.00,
                'area_construida' => 220.00,
                'endereco' => 'Rua Haddock Lobo',
                'numero' => '500',
                'complemento' => 'Cobertura',
                'caracteristicas' => 'Varanda gourmet, churrasqueira, vista panorâmica, elevador social e de serviço',
                'destaque' => 1,
                'tipo_imovel_id' => $apto['id'],
                'bairro_id' => $sp_jardins ? $sp_jardins['id'] : $sp_centro['id'],
                'usuario_id' => $corretor1['id'],
            ],
            [
                'titulo' => 'Terreno 500m² - Zona Norte',
                'descricao' => 'Excelente terreno plano, 500m², localizado em região em expansão. Pronto para construção. Documentação em dia.',
                'finalidade' => 'venda',
                'status' => 'vazio',
                'preco_venda' => 180000.00,
                'preco_aluguel' => null,
                'dormitorios' => 0,
                'banheiros' => 0,
                'garagem' => 0,
                'area_total' => 500.00,
                'area_construida' => null,
                'endereco' => 'Rua das Palmeiras',
                'numero' => 'S/N',
                'complemento' => '',
                'caracteristicas' => 'Terreno plano, documentação regularizada',
                'destaque' => 0,
                'tipo_imovel_id' => $terreno ? $terreno['id'] : $casa['id'],
                'bairro_id' => $sp_centro['id'],
                'usuario_id' => $corretor3['id'],
            ],
            [
                'titulo' => 'Apartamento 1 quarto - Copacabana',
                'descricao' => 'Apartamento compacto, 1 quarto, sala, cozinha americana, banheiro, bem localizado próximo ao metrô. Ideal para primeiro imóvel ou investimento.',
                'finalidade' => 'venda',
                'status' => 'vazio',
                'preco_venda' => 320000.00,
                'preco_aluguel' => null,
                'dormitorios' => 1,
                'banheiros' => 1,
                'garagem' => 1,
                'area_total' => 45.00,
                'area_construida' => 40.00,
                'endereco' => 'Av. Atlântica',
                'numero' => '2000',
                'complemento' => 'Apto 302',
                'caracteristicas' => 'Próximo ao metrô, fácil acesso',
                'destaque' => 0,
                'tipo_imovel_id' => $apto['id'],
                'bairro_id' => $rj_copa ? $rj_copa['id'] : $sp_centro['id'],
                'usuario_id' => $corretor2['id'],
            ],
            [
                'titulo' => 'Casa de Condomínio - Savassi',
                'descricao' => 'Casa em condomínio fechado, 3 quartos, sendo 1 suite, sala, cozinha, área de serviço, quintal e 2 vagas na garagem. Condomínio com piscina, quadra e playground.',
                'finalidade' => 'aluguel',
                'status' => 'vazio',
                'preco_venda' => null,
                'preco_aluguel' => 2800.00,
                'dormitorios' => 3,
                'banheiros' => 3,
                'garagem' => 2,
                'area_total' => 250.00,
                'area_construida' => 150.00,
                'endereco' => 'Rua da Bahia',
                'numero' => '1500',
                'complemento' => 'Lote 25',
                'caracteristicas' => 'Condomínio fechado, piscina, quadra, playground',
                'destaque' => 0,
                'tipo_imovel_id' => $casa['id'],
                'bairro_id' => $bh_savassi ? $bh_savassi['id'] : $sp_centro['id'],
                'usuario_id' => $corretor1['id'],
            ],
        ];

        // Insere cada imóvel, verificando se já existe antes
        foreach ($imoveis as $imovel) {
            // Verifica se já existe um imóvel com este título
            $existe = $imovelModel->where('titulo', $imovel['titulo'])->first();
            if (!$existe) {
                // Insere o imóvel
                $imovelModel->insert($imovel);
            }
        }

        echo "Seed de Imóveis executado com sucesso!\n";
    }
}
