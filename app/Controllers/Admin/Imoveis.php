<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ImovelModel;
use App\Models\TipoImovelModel;
use App\Models\BairroModel;
use App\Models\UsuarioModel;

/**
 * Controller para gerenciamento de Imóveis (Admin)
 * Permite criar, editar, listar e remover imóveis
 * Admin pode gerenciar imóveis de todos os corretores
 */
class Imoveis extends BaseController
{
    /**
     * página de listagem de imóveis
     * Lista todos os imóveis (admin vê todos os imóveis de todos os corretores)
     * @return string View com lista de imóveis
     */
    public function index()
    {
        $model = new ImovelModel();
        $builder = $model->baseQueryWithJoins()->orderBy('imoveis.created_at', 'DESC');

        // Admin vê TODOS os imóveis de todos os corretores (sem filtro)
        // A rota já garante que apenas admin acessa esta área,por isso não precisa aplicar o filtro de admin

        // Filtros administrativos opcionais
        $finalidade = $this->request->getGet('finalidade');
        if ($finalidade) $builder->where('imoveis.finalidade', $finalidade);

        // Pagina os resultados (15 imóveis por página)
        // Usa o Pager service diretamente com o builder customizado
        $pager = service('pager');
        $page = (int) ($this->request->getGet('page') ?? 1);
        $perPage = 15;
        
        // Conta total de resultados para o pager
        $total = $builder->countAllResults(false);
        
        // Calcula offset e obtém os resultados
        $offset = ($page - 1) * $perPage;
        $data['imoveis'] = $builder->limit($perPage, $offset)->get()->getResultArray();
        
        // Configura o pager
        $data['pager'] = $pager->store('default', $page, $perPage, $total);

        return view('admin/imoveis/index', $data);
    }

    /**
     * Exibe formulário para criar novo imóvel
     * @return string View do formulário de criação
     */
    public function create()
    {
        // Carrega dados necessários para os selects do formulário
        $data['tipos']   = (new TipoImovelModel())->orderBy('nome')->findAll();
        $data['bairros'] = (new BairroModel())->orderBy('cidade')->orderBy('nome')->findAll();
        $data['usuarios']= (new UsuarioModel())->orderBy('nome')->findAll(); // Lista de corretores

        return view('admin/imoveis/create', $data);
    }

    /**
     * Salva um novo imóvel no banco de dados
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function store()
    {
        // Regras de validação dos campos do formulário
        $rules = [
            'titulo'         => 'required|min_length[3]|max_length[150]',
            'finalidade'     => 'required|in_list[aluguel,venda]',
            'status'         => 'required|in_list[vazio,ocupado]',
            'tipo_imovel_id' => 'required|is_natural_no_zero',
            'bairro_id'      => 'required|is_natural_no_zero',
            'usuario_id'     => 'required|is_natural_no_zero', // Admin pode escolher o corretor pelo id do corretor mas é o nome do corretor que é exibido no formulário
            'preco_venda'    => 'permit_empty|decimal',
            'preco_aluguel'  => 'permit_empty|decimal',
            'dormitorios'    => 'permit_empty|integer',
            'banheiros'      => 'permit_empty|integer',
            'garagem'        => 'permit_empty|integer',
            'area_total'     => 'permit_empty|decimal',
            'area_construida'=> 'permit_empty|decimal',
            'destaque'       => 'permit_empty|in_list[0,1]',
        ];

        // Valida os dados do formulário
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new ImovelModel();
        // Obtém apenas os campos permitidos do POST
        $payload = $this->request->getPost([
            'titulo','descricao','preco_venda','preco_aluguel','finalidade','status',
            'dormitorios','banheiros','garagem','tipo_imovel_id','area_total','area_construida',
            'endereco','numero','complemento','caracteristicas','destaque','bairro_id','usuario_id',
        ]);

        // Normaliza o campo destaque (converte para 0 ou 1)pois o campo destaque é um booleano no banco de dados e no formulário é um checkbox
        $payload['destaque'] = $payload['destaque'] ? 1 : 0;//payload é o array que contém os dados do formulário

        // Se for corretor, força usar seu próprio ID (segurança adicional)
        // Mas como este é o controller Admin, normalmente não será necessário
        $userTipo = session()->get('user_tipo');
        $userId   = (int) (session()->get('user_id') ?? 0);
        if ($userTipo === 'corretor' && $userId > 0) {
            $payload['usuario_id'] = $userId;
        }

        // Insere o novo imóvel no banco de dados
        $imovelId = $model->insert($payload);
        
        // Registra a ação no log
        registrar_log("cadastro imovel{$imovelId}");
        
        return redirect()->to(site_url('admin/imoveis'))->with('success', 'Imóvel criado.');
    }

    /**
     * Exibe formulário para editar imóvel existente
     * @param int $id ID do imóvel
     * @return string View do formulário de edição
     */
    public function edit($id)
    {
        $model = new ImovelModel();
        $data['imovel']  = $model->find($id);//find busca o imóvel pelo id,quando o usuario clica no botão editar, o id é passado na URL e o codigo que define isso está no arquivo routes.php
        
        // Verifica se o imóvel existe
        if (!$data['imovel']) return redirect()->to(site_url('admin/imoveis'))->with('error','Imóvel não encontrado.');

        // Carrega dados necessários para os selects do formulário
        $data['tipos']   = (new TipoImovelModel())->orderBy('nome')->findAll();
        $data['bairros'] = (new BairroModel())->orderBy('cidade')->orderBy('nome')->findAll();
        $data['usuarios']= (new UsuarioModel())->orderBy('nome')->findAll(); // Lista de corretores

        return view('admin/imoveis/edit', $data);
    }

    /**
     * Atualiza um imóvel existente no banco de dados
     * @param int $id ID do imóvel
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function update($id)
    {
        // Regras de validação (mesmas do store)
        $rules = [
            'titulo'         => 'required|min_length[3]|max_length[150]',
            'finalidade'     => 'required|in_list[aluguel,venda]',
            'status'         => 'required|in_list[vazio,ocupado]',
            'tipo_imovel_id' => 'required|is_natural_no_zero',
            'bairro_id'      => 'required|is_natural_no_zero',
            'usuario_id'     => 'required|is_natural_no_zero', // Admin pode alterar o corretor
            'preco_venda'    => 'permit_empty|decimal',
            'preco_aluguel'  => 'permit_empty|decimal',
            'dormitorios'    => 'permit_empty|integer',
            'banheiros'      => 'permit_empty|integer',
            'garagem'        => 'permit_empty|integer',
            'area_total'     => 'permit_empty|decimal',
            'area_construida'=> 'permit_empty|decimal',
            'destaque'       => 'permit_empty|in_list[0,1]',
        ];

        // Valida os dados do formulário
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new ImovelModel();
        // Obtém apenas os campos permitidos do POST
        $payload = $this->request->getPost([
            'titulo','descricao','preco_venda','preco_aluguel','finalidade','status',
            'dormitorios','banheiros','garagem','tipo_imovel_id','area_total','area_construida',
            'endereco','numero','complemento','caracteristicas','destaque','bairro_id','usuario_id',
        ]);
        // Normaliza o campo destaque
        $payload['destaque'] = $payload['destaque'] ? 1 : 0;

        // Se for corretor, garante que só atualiza seus próprios imóveis
        $userTipo = session()->get('user_tipo');
        $userId   = (int) (session()->get('user_id') ?? 0);
        if ($userTipo === 'corretor' && $userId > 0) {
            $payload['usuario_id'] = $userId;
            // Verifica se o imóvel pertence ao corretor logado
            $current = $model->find($id);
            if (!$current || (int)$current['usuario_id'] !== $userId) {
                return redirect()->to(site_url('admin/imoveis'))->with('error', 'Acesso negado.');
            }
        }

        // Atualiza o imóvel no banco de dados
        $model->update($id, $payload);
        
        // Registra a ação no log
        registrar_log("atualizacao imovel{$id}");
        
        return redirect()->to(site_url('admin/imoveis'))->with('success', 'Imóvel atualizado.');
    }

    /**
     * Remove um imóvel do banco de dados
     * @param int $id ID do imóvel
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete($id)
    {
        $model = new ImovelModel();
        // Remove o imóvel (as fotos serão removidas automaticamente devido ao CASCADE na FK)
        $model->delete($id);
        
        // Registra a ação no log
        registrar_log("exclusao imovel{$id}");
        
        return redirect()->to(site_url('admin/imoveis'))->with('success', 'Imóvel removido.');
    }
}
