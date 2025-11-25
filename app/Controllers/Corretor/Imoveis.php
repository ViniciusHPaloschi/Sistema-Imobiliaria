<?php

namespace App\Controllers\Corretor;

use App\Controllers\BaseController;
use App\Models\ImovelModel;
use App\Models\TipoImovelModel;
use App\Models\BairroModel;

/**
 * Controller para gerenciamento de Imóveis (Corretor)
 * Permite criar, editar, listar e remover imóveis
 * Corretor só pode gerenciar seus próprios imóveis (filtrado por usuario_id)
 */
class Imoveis extends BaseController
{
    /**
     * Lista apenas os imóveis do corretor logado, para isso usamos o builder para fazer o select para obter os imóveis do corretor logado pelo usuario_id
     * @return string View com lista de imóveis do corretor
     */
    public function index()
    {
        $model = new ImovelModel(); //cria instância (novo objeto) do model ImovelModel
        $builder = $model->baseQueryWithJoins()->orderBy('imoveis.created_at', 'DESC');

        // Filtra apenas os imóveis do corretor logado
        $userId = (int) (session()->get('user_id') ?? 0); //prga o id do usuario na sessão
        $builder->where('imoveis.usuario_id', $userId); //builder faz o select para obter os imóveis do corretor logado

        // Pagina os resultados (15 imóveis por página)
        // Usa o Pager service diretamente com o builder customizado
        $pager = service('pager');
        $page = (int) ($this->request->getGet('page') ?? 1);
        $perPage = 15;
        
        // Conta total de resultados para o pager
        $total = $builder->countAllResults(false);
        
        // Calcula offset e obtém os resultados
        $offset = ($page - 1) * $perPage;//offset é o número de registros que serão pulados para a próxima página entao para a página 2, o offset é 15, para a página 3, o offset é 30, e assim por diante
        $data['imoveis'] = $builder->limit($perPage, $offset)->get()->getResultArray();
        
        // Configura o pager
        $data['pager'] = $pager->store('default', $page, $perPage, $total);

        return view('corretor/imoveis/index', $data);
    }

    /**
     * Exibe formulário para criar novo imóvel
     * Corretor não precisa escolher o responsável (será ele mesmo)
     * @return string View do formulário de criação
     */
    public function create()
    {
        // Carrega dados necessários para os selects do formulário
        $data['tipos']   = (new TipoImovelModel())->orderBy('nome')->findAll();
        $data['bairros'] = (new BairroModel())->orderBy('cidade')->orderBy('nome')->findAll();
        // Não carrega lista de usuários pois o corretor será automaticamente o responsável

        return view('corretor/imoveis/create', $data);
    }

    /**
     * Salva um novo imóvel no banco de dados
     * O imóvel é automaticamente atribuído ao corretor logado
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function store()
    {
        // Regras de validação (não inclui usuario_id pois será definido automaticamente)
        $rules = [
            'titulo'         => 'required|min_length[3]|max_length[150]',
            'finalidade'     => 'required|in_list[aluguel,venda]',
            'status'         => 'required|in_list[vazio,ocupado]',
            'tipo_imovel_id' => 'required|is_natural_no_zero',
            'bairro_id'      => 'required|is_natural_no_zero',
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
            'endereco','numero','complemento','caracteristicas','destaque','bairro_id',
        ]);
        // Normaliza o campo destaque
        $payload['destaque'] = $payload['destaque'] ? 1 : 0;
        
        // Força o dono como sendo o corretor logado (segurança)
        $payload['usuario_id'] = (int) (session()->get('user_id') ?? 0);

        // Insere o novo imóvel no banco de dados
        $imovelId = $model->insert($payload);
        
        // Registra a ação no log
        registrar_log("cadastro imovel{$imovelId}");
        
        return redirect()->to(site_url('corretor/imoveis'))->with('success', 'Imóvel criado.');
    }

    /**
     * Exibe formulário para editar imóvel existente
     * Verifica se o imóvel pertence ao corretor logado
     * @param int $id ID do imóvel
     * @return string View do formulário de edição
     */
    public function edit($id)
    {
        $model = new ImovelModel();
        $imovel = $model->find($id);
        $userId = (int) (session()->get('user_id') ?? 0);
        
        // Verifica se o imóvel existe e pertence ao corretor logado
        if (!$imovel || (int)$imovel['usuario_id'] !== $userId) {
            return redirect()->to(site_url('corretor/imoveis'))->with('error','Acesso negado.');
        }

        // Carrega dados necessários para os selects do formulário
        $data['imovel']  = $imovel;
        $data['tipos']   = (new TipoImovelModel())->orderBy('nome')->findAll();
        $data['bairros'] = (new BairroModel())->orderBy('cidade')->orderBy('nome')->findAll();
        return view('corretor/imoveis/edit', $data);
    }

    /**
     * Atualiza um imóvel existente no banco de dados
     * Verifica se o imóvel pertence ao corretor logado antes de atualizar
     * @param int $id ID do imóvel
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function update($id)
    {
        // Regras de validação (não inclui usuario_id)
        $rules = [
            'titulo'         => 'required|min_length[3]|max_length[150]',
            'finalidade'     => 'required|in_list[aluguel,venda]',
            'status'         => 'required|in_list[vazio,ocupado]',
            'tipo_imovel_id' => 'required|is_natural_no_zero',
            'bairro_id'      => 'required|is_natural_no_zero',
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
        $current = $model->find($id);
        $userId  = (int) (session()->get('user_id') ?? 0);
        
        // Verifica se o imóvel existe e pertence ao corretor logado
        if (!$current || (int)$current['usuario_id'] !== $userId) {
            return redirect()->to(site_url('corretor/imoveis'))->with('error','Acesso negado.');
        }

        // Obtém apenas os campos permitidos do POST
        $payload = $this->request->getPost([
            'titulo','descricao','preco_venda','preco_aluguel','finalidade','status',
            'dormitorios','banheiros','garagem','tipo_imovel_id','area_total','area_construida',
            'endereco','numero','complemento','caracteristicas','destaque','bairro_id',
        ]);
        // Normaliza o campo destaque
        $payload['destaque'] = $payload['destaque'] ? 1 : 0;
        
        // Reforço de segurança: garante que o usuario_id continua sendo do corretor logado
        $payload['usuario_id'] = $userId;

        // Atualiza o imóvel no banco de dados
        $model->update($id, $payload);
        
        // Registra a ação no log
        registrar_log("atualizacao imovel{$id}");
        
        return redirect()->to(site_url('corretor/imoveis'))->with('success', 'Imóvel atualizado.');
    }

    /**
     * Remove um imóvel do banco de dados
     * Verifica se o imóvel pertence ao corretor logado antes de remover
     * @param int $id ID do imóvel
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete($id)
    {
        $model = new ImovelModel();
        $current = $model->find($id);
        $userId  = (int) (session()->get('user_id') ?? 0);
        
        // Verifica se o imóvel existe e pertence ao corretor logado
        if (!$current || (int)$current['usuario_id'] !== $userId) {
            return redirect()->to(site_url('corretor/imoveis'))->with('error','Acesso negado.');
        }

        // Remove o imóvel (as fotos serão removidas automaticamente devido ao CASCADE na FK)
        $model->delete($id);
        
        // Registra a ação no log
        registrar_log("exclusao imovel{$id}");
        
        return redirect()->to(site_url('corretor/imoveis'))->with('success', 'Imóvel removido.');
    }
}
