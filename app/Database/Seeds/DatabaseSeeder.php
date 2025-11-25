<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Seeder principal que executa todos os outros seeders na ordem correta
 * 
 * Este seeder coordena a execução de todos os seeders do sistema,
 * garantindo que sejam executados na ordem correta (respeitando dependências):
 * 1. Usuários (precisa existir antes de criar imóveis)
 * 2. Tipos de Imóveis (precisa existir antes de criar imóveis)
 * 3. Bairros (precisa existir antes de criar imóveis)
 * 4. Imóveis (depende de todos os anteriores)
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Executa todos os seeders na ordem correta
     * @return void
     */
    public function run(): void
    {
        // Executa os seeders na ordem de dependência
        $this->call('UsuariosSeeder');       // 1. Cria usuários (admin e corretores)
        $this->call('TiposImoveisSeeder');   // 2. Cria tipos de imóveis
        $this->call('BairrosSeeder');        // 3. Cria bairros
        $this->call('ImoveisSeeder');        // 4. Cria imóveis (depende dos anteriores)

        // Exibe mensagem de sucesso e credenciais de acesso
        echo "\n✅ Todos os seeders foram executados com sucesso!\n";
        echo "\n📋 Credenciais de acesso:\n";
        echo "   Admin: admin@imobiliaria.com / admin123\n";
        echo "   Corretor: joao@imobiliaria.com / corretor123\n";
        echo "   Corretor: maria@imobiliaria.com / corretor123\n";
        echo "   Corretor: carlos@imobiliaria.com / corretor123\n";
        echo "\n";
    }
}
