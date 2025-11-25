<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController - Classe Base para todos os Controllers
 *
 * BaseController fornece um local conveniente para carregar componentes
 * e executar funções que são necessárias para todos os controllers.
 * Estenda esta classe em qualquer novo controller:
 *     class Home extends BaseController
 *
 * Por segurança, certifique-se de declarar quaisquer novos métodos como protected ou private.
 * 
 * Esta classe é usada por todos os controllers do sistema como base comum.
 */
abstract class BaseController extends Controller
{
    /**
     * Instância do objeto Request principal.
     * Contém informações sobre a requisição HTTP atual.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * Array de helpers que serão carregados automaticamente quando
     * a classe for instanciada. Estes helpers estarão disponíveis
     * para todos os outros controllers que estendem BaseController.
     *
     * @var list<string>
     */
    protected $helpers = [];

    /**
     * Certifique-se de declarar propriedades para qualquer propriedade que você inicializou.
     * A criação de propriedade dinâmica está deprecated no PHP 8.2.
     */
    // protected $session;

    /**
     * Inicializa o controller
     * Método chamado automaticamente pelo CodeIgniter antes de executar qualquer método do controller
     * 
     * @param RequestInterface $request Objeto de requisição
     * @param ResponseInterface $response Objeto de resposta
     * @param LoggerInterface $logger Objeto de logger
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Não edite esta linha
        parent::initController($request, $response, $logger);

        // Pré-carregue quaisquer models, bibliotecas, etc, aqui.

        // Exemplo: $this->session = service('session');
    }
}
