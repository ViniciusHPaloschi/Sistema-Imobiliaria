<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TipoImovelModel;

/**
 * Controller para gerenciamento de Tipos de Imóveis (Admin)
 * Permite criar, editar, listar e remover tipos de imóveis
 * Tipos são categorias de imóveis (ex: Casa, Apartamento, Terreno)
 */
class Tipos extends BaseController
{
    /**
     * Lista todos os tipos de imóveis
     * @return string View com lista de tipos
     */
    public function index()
    {
        $model = new TipoImovelModel();
        // Pagina os resultados (15 tipos por página)
        $data['tipos'] = $model->orderBy('nome')->paginate(15);
        $data['pager'] = $model->pager;
        return view('admin/tipos/index', $data);
    }

    /**
     * Exibe formulário para criar novo tipo de imóvel
     * @return string View do formulário de criação
     */
    public function create()
    {
        return view('admin/tipos/create');
    }

    /**
     * Salva um novo tipo de imóvel no banco de dados
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function store()
    {
        // Regras de validação
        $rules = ['nome' => 'required|min_length[2]|max_length[100]'];
        
        // Valida os dados do formulário
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        // Insere o novo tipo no banco de dados
        $model = new TipoImovelModel();
        $model->insert([
            'nome' => $this->request->getPost('nome'),
            'descricao' => $this->request->getPost('descricao'), // Opcional
        ]);
        return redirect()->to(site_url('admin/tipos'))->with('success','Tipo criado.');
    }

    /**
     * Exibe formulário para editar tipo de imóvel existente
     * @param int $id ID do tipo
     * @return string View do formulário de edição
     */
    public function edit($id)
    {
        $model = new TipoImovelModel();
        $data['tipo'] = $model->find($id);
        
        // Verifica se o tipo existe
        if (!$data['tipo']) return redirect()->to(site_url('admin/tipos'))->with('error','Não encontrado.');
        return view('admin/tipos/edit', $data);
    }

    /**
     * Atualiza um tipo de imóvel existente no banco de dados
     * @param int $id ID do tipo
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function update($id)
    {
        // Regras de validação (mesmas do store)
        $rules = ['nome' => 'required|min_length[2]|max_length[100]'];
        
        // Valida os dados do formulário
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        // Atualiza o tipo no banco de dados
        $model = new TipoImovelModel();
        $model->update($id, [
            'nome' => $this->request->getPost('nome'),
            'descricao' => $this->request->getPost('descricao'), // Opcional
        ]);
        return redirect()->to(site_url('admin/tipos'))->with('success','Tipo atualizado.');
    }

    /**
     * Remove um tipo de imóvel do banco de dados
     * @param int $id ID do tipo
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete($id)
    {
        $model = new TipoImovelModel();
        // Remove o tipo (cuidado: pode falhar se houver imóveis usando este tipo devido à FK)
        $model->delete($id);
        return redirect()->to(site_url('admin/tipos'))->with('success','Tipo removido.');
    }
}
