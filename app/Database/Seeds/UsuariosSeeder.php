<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\UsuarioModel;

/**
 * Seeder para popular a tabela de Usuários
 * Cria usuários de exemplo: 1 administrador e vários corretores
 * As senhas serão automaticamente hasheadas pelo hook do UsuarioModel
 */
class UsuariosSeeder extends Seeder
{
    /**
     * Executa o seed de usuários
     * Cria usuários de exemplo caso ainda não existam (verifica por email)
     * @return void
     */
    public function run(): void
    {
        $model = new UsuarioModel();

        // Lista de usuários a serem criados
        $usuarios = [
            // Administrador do sistema
            [
                'nome' => 'Administrador',
                'email' => 'admin@imobiliaria.com',
                'senha' => 'admin123', // será hashado pelo model (hook beforeInsert)
                'tipo' => 'admin',
            ],
            // Corretores de exemplo
            [
                'nome' => 'João Silva',
                'email' => 'joao@imobiliaria.com',
                'senha' => 'corretor123', // será hashado pelo model
                'tipo' => 'corretor',
            ],
            [
                'nome' => 'Maria Santos',
                'email' => 'maria@imobiliaria.com',
                'senha' => 'corretor123',
                'tipo' => 'corretor',
            ],
            [
                'nome' => 'Carlos Oliveira',
                'email' => 'carlos@imobiliaria.com',
                'senha' => 'corretor123',
                'tipo' => 'corretor',
            ],
            [
                'nome' => 'Ana Costa',
                'email' => 'ana@imobiliaria.com',
                'senha' => 'corretor123',
                'tipo' => 'corretor',
            ],
        ];

        // Insere cada usuário, verificando se já existe antes
        foreach ($usuarios as $usuario) {
            // Verifica se já existe um usuário com este email
            $existe = $model->where('email', $usuario['email'])->first();
            if (!$existe) {
                // Insere o usuário (a senha será hasheada automaticamente pelo model)
                $model->insert($usuario);
            }
        }

        echo "Seed de Usuários executado com sucesso!\n";
    }
}
