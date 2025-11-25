<?php

namespace App\Controllers\Corretor;

use App\Controllers\BaseController;
use App\Models\FotosImoveisModel;
use App\Models\ImovelModel;

/**
 * Controller para gerenciamento de Fotos de Imóveis (Corretor)
 * Permite fazer upload, definir capa e remover fotos de imóveis
 * Corretor só pode gerenciar fotos de seus próprios imóveis
 */
class Fotos extends BaseController
{
    /**
     * Verifica se o corretor tem acesso ao imóvel
     * Impede que corretores acessem fotos de imóveis de outros corretores
     * @param int $imovelId ID do imóvel
     * @return \CodeIgniter\HTTP\RedirectResponse|null Retorna redirect se acesso negado, null se permitido
     */
    private function verificarAcesso($imovelId)
    {
        $userId = (int) (session()->get('user_id') ?? 0);
        $imovel = (new ImovelModel())->find((int)$imovelId);
        
        // Verifica se o imóvel existe e pertence ao corretor logado
        if (!$imovel || (int)$imovel['usuario_id'] !== $userId) {
            return redirect()->to(site_url('corretor/imoveis'))
                ->with('error', 'Acesso negado.');
        }
        
        return null;
    }

    /**
     * Lista todas as fotos de um imóvel específico
     * Verifica acesso antes de exibir
     * @param int $imovelId ID do imóvel
     * @return string View com galeria de fotos
     */
    public function index($imovelId)
    {
        // Verifica se o corretor tem acesso a este imóvel
        $check = $this->verificarAcesso($imovelId);
        if ($check) return $check;

        // Busca todas as fotos do imóvel, ordenando por capa primeiro
        $fotos = (new FotosImoveisModel())
            ->where('imovel_id', (int)$imovelId)
            ->orderBy('capa', 'DESC')
            ->orderBy('id', 'ASC')
            ->findAll();

        return view('corretor/fotos/index', [
            'imovel_id' => (int)$imovelId,
            'fotos'     => $fotos,
        ]);
    }

    /**
     * Faz upload de novas fotos para um imóvel
     * Permite upload múltiplo de imagens
     * Verifica acesso antes de fazer upload
     * @param int $imovelId ID do imóvel
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function store($imovelId)
    {
        // Verifica se o corretor tem acesso a este imóvel
        $check = $this->verificarAcesso($imovelId);
        if ($check) return $check;

        $imovelId = (int)$imovelId;

        // Regras de validação para upload de arquivos
        $rules = [
            'fotos' => [
                'uploaded[fotos]',  // Arquivo deve ter sido enviado
                'is_image[fotos]', // Deve ser uma imagem
                'mime_in[fotos,image/jpg,image/jpeg,image/png,image/webp]', // Tipos MIME permitidos
                'max_size[fotos,4096]', // Tamanho máximo: 4MB
            ],
        ];

        // Valida os arquivos enviados
        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        // Obtém todos os arquivos enviados (permite múltiplos arquivos)
        $files = $this->request->getFileMultiple('fotos') ?? [];

        // Define o caminho onde os arquivos serão salvos
        $uploadPath = FCPATH . 'uploads/imoveis/' . $imovelId . '/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0775, true); // Cria o diretório se não existir
        }

        $model = new FotosImoveisModel();

        // Processa cada arquivo enviado
        foreach ($files as $file) {
            // Verifica se o arquivo é válido e ainda não foi movido
            if (!$file->isValid() || $file->hasMoved()) {
                continue;
            }
            
            // Gera um nome aleatório para o arquivo (evita conflitos)
            $newName = $file->getRandomName();
            // Move o arquivo para o diretório de upload
            $file->move($uploadPath, $newName);

            // Salva os dados da foto no banco de dados
            $model->insert([
                'imovel_id'    => $imovelId,
                'caminho'      => 'uploads/imoveis/' . $imovelId . '/',
                'nome_arquivo' => $newName,
                'capa'         => 0, // Nova foto não é capa por padrão
            ]);
        }

        return redirect()->to(site_url("corretor/imoveis/{$imovelId}/fotos"))->with('success','Fotos enviadas.');
    }

    /**
     * Define uma foto como foto de capa do imóvel
     * Remove a capa atual e define a nova
     * Verifica acesso e se a foto pertence ao imóvel
     * @param int $imovelId ID do imóvel
     * @param int $fotoId ID da foto
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function setCapa($imovelId, $fotoId)
    {
        // Verifica se o corretor tem acesso a este imóvel
        $check = $this->verificarAcesso($imovelId);
        if ($check) return $check;

        $model = new FotosImoveisModel();
        $foto = $model->find((int)$fotoId);
        
        // Verifica se a foto existe e pertence ao imóvel
        if (!$foto || (int)$foto['imovel_id'] !== (int)$imovelId) {
            return redirect()->back()->with('error', 'Foto não encontrada.');
        }

        // Remove a capa atual de todas as fotos do imóvel
        $model->where('imovel_id', (int)$imovelId)->set(['capa' => 0])->update();
        
        // Define a foto selecionada como nova capa
        $model->update((int)$fotoId, ['capa' => 1]);
        
        return redirect()->back()->with('success','Capa definida.');
    }

    /**
     * Remove uma foto do imóvel
     * Remove tanto o arquivo físico quanto o registro no banco
     * Verifica acesso antes de remover
     * @param int $imovelId ID do imóvel
     * @param int $fotoId ID da foto
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete($imovelId, $fotoId)
    {
        // Verifica se o corretor tem acesso a este imóvel
        $check = $this->verificarAcesso($imovelId);
        if ($check) return $check;

        $model = new FotosImoveisModel();
        $foto  = $model->find((int)$fotoId);
        
        // Verifica se a foto existe e pertence ao imóvel
        if ($foto && (int)$foto['imovel_id'] === (int)$imovelId) {
            // Remove o arquivo físico do servidor
            $filePath = FCPATH . $foto['caminho'] . $foto['nome_arquivo'];
            if (is_file($filePath)) {
                @unlink($filePath); // @ suprime erros caso o arquivo já não exista
            }
            
            // Remove o registro do banco de dados
            $model->delete((int)$fotoId);
        }
        
        return redirect()->back()->with('success','Foto removida.');
    }
}
