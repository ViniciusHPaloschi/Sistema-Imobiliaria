<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ImovelModel;
use App\Models\FotosImoveisModel;

/**
 * Controller para páginas públicas de imóveis
 * Gerencia a exibição pública de imóveis para visitantes do site
 */
class ImoveisPublico extends BaseController
{
    /**
     * Exibe a página de detalhes de um imóvel
     * @param int $id ID do imóvel
     * @return string View com detalhes do imóvel
     * @throws \CodeIgniter\Exceptions\PageNotFoundException Se o imóvel não for encontrado
     */
    public function show($id)
    {
        $imoveis = new ImovelModel(); //cria instância (novo objeto) do model ImovelModel
        $fotos   = new FotosImoveisModel(); //cria instância (novo objeto) do model FotosImoveisModel

        // Busca o imóvel com joins para obter informações relacionadas (tipo, bairro, usuário)
        // O método first() é do Model, não do Builder. Para Builder customizado, usa get()->getRowArray()
        $imovel = $imoveis->baseQueryWithJoins()
            ->where('imoveis.id', (int)$id)
            ->get()
            ->getRowArray();

        // Verifica se o imóvel existe
        if (!$imovel) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Imóvel não encontrado');
        }

        // Busca todas as fotos do imóvel correspondente ao id passado na URL, ordenando por capa primeiro, depois por ID
        $galeria = $fotos->where('imovel_id', (int)$id)
            ->orderBy('capa', 'DESC')
            ->orderBy('id', 'ASC')
            ->findAll();

        return view('publico/imovel_show', compact('imovel','galeria'));
    }

    /**
     * Lista imóveis públicos com filtros
     * Permite filtrar por finalidade, tipo, bairro, preço, status, busca textual e destaque
     * @return string View com lista de imóveis
     */
    public function index()
{
    $imoveis = new \App\Models\ImovelModel();
    $tipos   = new \App\Models\TipoImovelModel();
    $bairros = new \App\Models\BairroModel();
    $fotos   = new \App\Models\FotosImoveisModel();

    // Obtém parâmetros de filtro da URL/ input do usuário
    $finalidade = $this->request->getGet('finalidade'); // venda|aluguel
    $tipoId     = $this->request->getGet('tipo');
    $bairroId   = $this->request->getGet('bairro');
    $precoMin   = $this->request->getGet('preco_min');
    $precoMax   = $this->request->getGet('preco_max');
    $destaque   = $this->request->getGet('destaque');
    $status     = $this->request->getGet('status');
    $q          = $this->request->getGet('q');

    // Prepara array de filtros para usar o método applyFilters do model
    $filters = [
        'finalidade'     => $finalidade,
        'status'         => $status,
        'tipo_imovel_id' => $tipoId,
        'bairro_id'      => $bairroId,
        'preco_min'      => $precoMin,
        'preco_max'      => $precoMax,
        'q'              => $q,
        'destaque'       => $destaque === '1' ? 1 : null,
    ];

    // Inicia a query base com joins e aplica filtros usando o método do model
    $builder = $imoveis->baseQueryWithJoins();
    $builder = $imoveis->applyFilters($builder, $filters);
    
    // Aplica ordenação (destaques primeiro, depois por data de criação)
    $builder->orderBy('imoveis.destaque', 'DESC')->orderBy('imoveis.created_at', 'DESC');

    // Carrega listas para os selects de filtro
    $data['tipos']   = $tipos->orderBy('nome')->findAll();
    $data['bairros'] = $bairros->orderBy('cidade')->orderBy('nome')->findAll();
    
    // Passa todos os filtros de volta para a view (para manter os valores selecionados)
    $data['finalidade'] = $finalidade;
    $data['tipoId']     = $tipoId;
    $data['bairroId']   = $bairroId;
    $data['precoMin']   = $precoMin;
    $data['precoMax']   = $precoMax;
    $data['destaque']   = $destaque;
    $data['status']     = $status;
    $data['q']          = $q;

    // Pagina os resultados (12 imóveis por página)
    // Usa o Pager service diretamente com o builder customizado
    $pager = service('pager');
    $page = (int) ($this->request->getGet('page') ?? 1);
    $perPage = 12;
    
    // Conta total de resultados para o pager
    $total = $builder->countAllResults(false);
    
    // Calcula offset e obtém os resultados
    $offset = ($page - 1) * $perPage;
    $data['imoveis'] = $builder->limit($perPage, $offset)->get()->getResultArray();
    
    // Configura o pager
    $data['pager'] = $pager->store('default', $page, $perPage, $total);

    // Mapeia a foto de capa de cada imóvel para exibição na listagem
    $capas = [];
    if (!empty($data['imoveis']) && is_array($data['imoveis'])) {
        $ids = array_column($data['imoveis'], 'id');
        if (!empty($ids)) {
            // Busca fotos de capa de todos os imóveis da página atual
            $galeria = $fotos->whereIn('imovel_id', $ids)
                ->orderBy('capa', 'DESC')
                ->orderBy('id', 'ASC')
                ->findAll();
            // Armazena apenas a primeira foto (capa) de cada imóvel
            foreach ($galeria as $g) {
                $imovelId = (int)$g['imovel_id'];
                if (!isset($capas[$imovelId])) {
                    $capas[$imovelId] = $g;
                }
            }
        }
    }
    $data['capas'] = $capas;

    return view('publico/imoveis_index', $data);
}

}
