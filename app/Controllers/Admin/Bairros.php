<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BairroModel;

/**
 * Controller para gerenciamento de Bairros (Admin)
 * Permite criar, editar, listar e remover bairros
 */
class Bairros extends BaseController
{
    /**
     * Lista todos os bairros com busca opcional
     * @return string View com lista de bairros
     */
    public function index()
    {
        $model = new BairroModel();

        // Obtém parâmetro de busca
        $q = $this->request->getGet('q');
        $builder = $model->orderBy('cidade')->orderBy('nome');

        // Aplica busca em nome, cidade, estado ou CEP se fornecido
        if ($q) {
            $builder->groupStart()
                ->like('nome', $q)
                ->orLike('cidade', $q)
                ->orLike('estado', $q)
                ->orLike('cep', $q)
            ->groupEnd();
        }

        // Pagina os resultados (15 bairros por página)
        $data['bairros'] = $builder->paginate(15);
        $data['pager']   = $model->pager;
        $data['q']       = $q;

        return view('admin/bairros/index', $data);
    }

    /**
     * Exibe formulário para criar novo bairro
     * @return string View do formulário de criação
     */
    public function create()
    {
        return view('admin/bairros/create');
    }

    /**
     * Salva um novo bairro no banco de dados
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function store()
    {
        // Regras de validação
        $rules = [
            'nome'   => 'required|min_length[2]|max_length[150]',
            'cidade' => 'required|min_length[2]|max_length[150]',
            'estado' => 'required|exact_length[2]',
            'cep'    => 'permit_empty|max_length[9]',
        ];

        // Valida os dados do formulário
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Insere o novo bairro no banco de dados
        $model = new BairroModel(); //O controller está fazendo as requisições ao banco de dados usando as regras definidas no model bem como seus métodos para inserção, atualização, busca, etc.
        $model->insert([
            'nome'   => $this->request->getPost('nome'),
            'cidade' => $this->request->getPost('cidade'),
            'estado' => strtoupper($this->request->getPost('estado')), // Converte para maiúsculas
            'cep'    => $this->request->getPost('cep') ?: null,
        ]);

        return redirect()->to(site_url('admin/bairros'))->with('success', 'Bairro criado.');
    }

    /**
     * Exibe formulário para editar bairro existente
     * @param int $id ID do bairro
     * @return string View do formulário de edição
     */
    public function edit($id)
    {
        $model = new BairroModel();
        $data['bairro'] = $model->find($id);
        
        // Verifica se o bairro existe
        if (!$data['bairro']) {
            return redirect()->to(site_url('admin/bairros'))->with('error', 'Bairro não encontrado.');
        }
        return view('admin/bairros/edit', $data);
    }

    /**
     * Atualiza um bairro existente no banco de dados
     * @param int $id ID do bairro
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function update($id)
    {
        // Regras de validação (mesmas do store)
        $rules = [
            'nome'   => 'required|min_length[2]|max_length[150]',
            'cidade' => 'required|min_length[2]|max_length[150]',
            'estado' => 'required|exact_length[2]',
            'cep'    => 'permit_empty|max_length[9]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new BairroModel();
        $model->update($id, [
            'nome'   => $this->request->getPost('nome'),
            'cidade' => $this->request->getPost('cidade'),
            'estado' => strtoupper($this->request->getPost('estado')),
            'cep'    => $this->request->getPost('cep') ?: null,
        ]);

        return redirect()->to(site_url('admin/bairros'))->with('success', 'Bairro atualizado.');
    }

    /**
     * Remove um bairro do banco de dados
     * Cuidado: pode falhar se houver imóveis usando este bairro devido à foreign key
     * @param int $id ID do bairro
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete($id)
    {
        $model = new BairroModel();
        // Remove o bairro (pode falhar se houver imóveis relacionados devido ao RESTRICT na FK)
        $model->delete($id);
        return redirect()->to(site_url('admin/bairros'))->with('success', 'Bairro removido.');
    }
}
