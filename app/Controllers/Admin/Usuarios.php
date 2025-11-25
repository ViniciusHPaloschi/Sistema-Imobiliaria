<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UsuarioModel;

/**
 * Controller para gerenciamento de Usuários (Admin)
 * Permite criar, editar, listar e remover usuários (administradores e corretores)
 * Apenas administradores podem acessar estas funcionalidades
 */
class Usuarios extends BaseController
{
    /**
     * Lista todos os usuários cadastrados
     * @return string View com lista de usuários
     */
    public function index()//exibe a lista de usuários ja cadastrados
    {
        $model = new UsuarioModel();
        // Pagina os resultados (15 usuários por página)
        $data['usuarios'] = $model->orderBy('nome')->paginate(15);
        $data['pager'] = $model->pager;
        return view('admin/usuarios/index', $data);
    }

    /**
     * Exibe formulário para criar novo usuário
     * @return string View do formulário de criação
     */
    public function create()
    {
        return view('admin/usuarios/create');
    }

    /**
     * Salva um novo usuário no banco de dados
     * A senha será automaticamente hasheada pelo model (hook beforeInsert)
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function store()
    {
        // Regras de validação
        $rules = [
            'nome'  => 'required|min_length[3]|max_length[150]',
            'email' => 'required|valid_email|max_length[191]|is_unique[usuarios.email]', // Email deve ser único
            'senha' => 'required|min_length[6]|max_length[255]',
            'tipo'  => 'required|in_list[admin,corretor]',
        ];

        // Valida os dados do formulário
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }   //serve para verificar se os dados do formulário são válidos (obedecem as regras de validação definidas no $rules)

        // Insere o novo usuário no banco de dados
        // A senha será hasheada automaticamente pelo hook hashPassword do model
        $model = new UsuarioModel();
        $payload = $this->request->getPost(['nome', 'email', 'senha', 'tipo']);
        $model->insert($payload);

        return redirect()->to(site_url('admin/usuarios'))->with('success', 'Usuário criado com sucesso.');
    }  
    
    //hash serve para criptografar a senha do usuário antes de salvar no banco de dados

    /**
     * Exibe formulário para editar usuário existente
     * @param int $id ID do usuário
     * @return string View do formulário de edição
     */
    public function edit($id)
    {
        $model = new UsuarioModel();
        $data['usuario'] = $model->find($id);
        
        // Verifica se o usuário existe
        if (!$data['usuario']) {
            return redirect()->to(site_url('admin/usuarios'))->with('error', 'Usuário não encontrado.');
        }

        return view('admin/usuarios/edit', $data);
    }

    /**
     * Atualiza um usuário existente no banco de dados
     * Se a senha não for informada, mantém a senha atual
     * @param int $id ID do usuário
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function update($id)
    {
        $model = new UsuarioModel();
        $usuario = $model->find($id);
        
        // Verifica se o usuário existe
        if (!$usuario) {
            return redirect()->to(site_url('admin/usuarios'))->with('error', 'Usuário não encontrado.');
        }

        // Regras de validação (email único exceto para o próprio usuário)
        $rules = [
            'nome'  => 'required|min_length[3]|max_length[150]',
            'email' => "required|valid_email|max_length[191]|is_unique[usuarios.email,id,{$id}]", // Permite manter o mesmo email
            'senha' => 'permit_empty|min_length[6]|max_length[255]', // Senha é opcional na edição
            'tipo'  => 'required|in_list[admin,corretor]',
        ];

        // Valida os dados do formulário
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Obtém os dados do formulário (sem senha ainda)
        $payload = $this->request->getPost(['nome', 'email', 'tipo']);
        
        // Só atualiza senha se foi informada (senão mantém a senha atual)
        $senha = $this->request->getPost('senha');
        if (!empty($senha)) {
            $payload['senha'] = $senha; // Será hasheada automaticamente pelo hook hashPassword do model
        }

        // Atualiza o usuário no banco de dados
        $model->update($id, $payload);

        return redirect()->to(site_url('admin/usuarios'))->with('success', 'Usuário atualizado com sucesso.');
    }

    /**
     * Remove um usuário do banco de dados
     * Impede que o usuário exclua a si mesmo
     * @param int $id ID do usuário
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete($id)
    {
        $model = new UsuarioModel();
        $usuario = $model->find($id);
        
        // Verifica se o usuário existe
        if (!$usuario) {
            return redirect()->to(site_url('admin/usuarios'))->with('error', 'Usuário não encontrado.');
        }

        // Não permite excluir o próprio usuário logado
        $userId = (int) (session()->get('user_id') ?? 0);
        if ((int)$id === $userId) {
            return redirect()->to(site_url('admin/usuarios'))->with('error', 'Você não pode excluir seu próprio usuário.');
        }

        // Remove o usuário do banco de dados
        $model->delete($id);

        return redirect()->to(site_url('admin/usuarios'))->with('success', 'Usuário removido com sucesso.');
    }
}
