<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\FotosImoveisModel;
use App\Models\ImovelModel;

/**
 * Controller para gerenciamento de Fotos de Imóveis (Admin)
 * Permite fazer upload, definir capa e remover fotos de imóveis
 * Admin pode gerenciar fotos de todos os imóveis
 */
class Fotos extends BaseController
{
    /**
     * Lista todas as fotos de um imóvel específico
     * @param int $imovelId ID do imóvel
     * @return string View com galeria de fotos
     */
    public function index($imovelId)
    {
        // Busca todas as fotos do imóvel, ordenando por capa primeiro
        $fotos = (new FotosImoveisModel())
            ->where('imovel_id', (int)$imovelId)//busca todas as fotos do imóvel que corresponde ao id passado na URL
            ->orderBy('capa', 'DESC')
            ->orderBy('id', 'ASC')
            ->findAll();

        return view('admin/fotos/index', [
            'imovel_id' => (int)$imovelId,
            'fotos'     => $fotos,
        ]);//view exibe a galeria de fotos do imóvel que corresponde ao id passado na URL
    }

    /**
     * Faz upload de novas fotos para um imóvel
     * Permite upload múltiplo de imagens
     * @param int $imovelId ID do imóvel
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function store($imovelId)
    {
        $imovelId = (int)$imovelId;

        // Garante que o imóvel existe para não violar foreign key
        $imovel = (new ImovelModel())->find($imovelId);//find busca o imóvel pelo id,quando o usuario clica no botão adicionar fotos, o id é passado na URL e o codigo que define isso está no arquivo routes.php
        if (!$imovel) {
            return redirect()->back()->with('errors', ['imovel' => 'Imóvel não encontrado.']);
        }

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
        // Salva em diretório público para ser servível pelo servidor web
        $uploadPath = FCPATH . 'uploads/imoveis/' . $imovelId . '/';// pasta onde os arquivos serão salvos é uploads/imoveis/id_do_imovel/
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

        return redirect()->to(site_url("admin/imoveis/{$imovelId}/fotos"))->with('success','Fotos enviadas.');
    }

    /**
     * Define uma foto como foto de capa do imóvel
     * Remove a capa atual e define a nova
     * @param int $imovelId ID do imóvel
     * @param int $fotoId ID da foto
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function setCapa($imovelId, $fotoId)
    {
        $model = new FotosImoveisModel();
        
        // Remove a capa atual de todas as fotos do imóvel para que a nova foto seja a capa
        $model->where('imovel_id', (int)$imovelId)->set(['capa' => 0])->update();
        
        // Define a foto selecionada como nova capa
        $model->update((int)$fotoId, ['capa' => 1]);//esses comandos uptade, insert... vem do query builder do codeigniter
        
        return redirect()->back()->with('success','Capa definida.');
    }

    /**
     * Remove uma foto do imóvel
     * Remove tanto o arquivo físico quanto o registro no banco
     * @param int $imovelId ID do imóvel
     * @param int $fotoId ID da foto
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete($imovelId, $fotoId)
    {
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
