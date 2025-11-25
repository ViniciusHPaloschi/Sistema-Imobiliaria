<?php

namespace Config;

use CodeIgniter\Config\Filters as BaseFilters;
use CodeIgniter\Filters\Cors;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\ForceHTTPS;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\PageCache;
use CodeIgniter\Filters\PerformanceMetrics;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseFilters
{
    /**
     * Configura aliases para classes de Filtros
     * Facilita o uso dos filtros nas rotas usando nomes simples ao invés de classes completas
     *
     * @var array<string, class-string|list<class-string>>
     *
     * [filter_name => classname]
     * ou [filter_name => [classname1, classname2, ...]]
     */
    public array $aliases = [
        'csrf'          => CSRF::class,          // Proteção contra CSRF
        'toolbar'       => DebugToolbar::class,  // Barra de debug
        'honeypot'      => Honeypot::class,      // Proteção contra bots
        'invalidchars'  => InvalidChars::class,  // Validação de caracteres
        'secureheaders' => SecureHeaders::class, // Headers de segurança
        'cors'          => Cors::class,          // Controle CORS
        'forcehttps'    => ForceHTTPS::class,    // Forçar HTTPS
        'pagecache'     => PageCache::class,     // Cache de páginas
        'performance'   => PerformanceMetrics::class, // Métricas de performance
        'auth'          => \App\Filters\AuthFilter::class, // Filtro de autenticação customizado
    ];

    /**
     * Lista de filtros especiais obrigatórios
     * 
     * Os filtros listados aqui são especiais. Eles são aplicados antes e depois
     * de outros tipos de filtros, e sempre aplicados mesmo se uma rota não existir.
     * 
     * Os filtros configurados por padrão fornecem funcionalidade do framework.
     * Se removidos, essas funções não funcionarão mais.
     *
     * @see https://codeigniter.com/user_guide/incoming/filters.html#provided-filters
     *
     * @var array{before: list<string>, after: list<string>}
     */
    public array $required = [
        'before' => [
            'forcehttps', // Força requisições HTTPS globalmente
            'pagecache',  // Cache de páginas web
        ],
        'after' => [
            'pagecache',   // Cache de páginas web
            'performance', // Métricas de performance
            'toolbar',     // Barra de debug (apenas em ambiente de desenvolvimento)
        ],
    ];

    /**
     * Lista de aliases de filtros que são sempre
     * aplicados antes e depois de cada requisição.
     * 
     * Filtros globais são aplicados automaticamente a todas as rotas.
     * Use 'except' para excluir rotas específicas.
     *
     * @var array{
     *     before: array<string, array{except: list<string>|string}>|list<string>,
     *     after: array<string, array{except: list<string>|string}>|list<string>
     * }
     */
    public array $globals = [
        'before' => [
            // 'honeypot',     // Proteção contra bots (descomente para ativar)
            // 'csrf',         // Proteção CSRF global (descomente para ativar)
            // 'invalidchars', // Validação de caracteres (descomente para ativar)
        ],
        'after' => [
            // 'honeypot',      // Proteção contra bots (descomente para ativar)
            // 'secureheaders', // Headers de segurança (descomente para ativar)
        ],
    ];

    /**
     * Lista de aliases de filtros que funcionam em um
     * método HTTP particular (GET, POST, etc.).
     *
     * Exemplo:
     * 'POST' => ['foo', 'bar']
     *
     * Se você usar isso, deve desabilitar auto-routing porque auto-routing
     * permite que qualquer método HTTP acesse um controller. Acessar o controller
     * com um método que você não espera pode bypassar o filtro.
     *
     * @var array<string, list<string>>
     */
    public array $methods = [];

    /**
     * Lista de aliases de filtros que devem rodar em padrões
     * de URI específicos (antes ou depois).
     *
     * Exemplo:
     * 'isLoggedIn' => ['before' => ['account/*', 'profiles/*']]
     * 
     * Isso aplicaria o filtro 'isLoggedIn' antes de qualquer rota que comece
     * com 'account/' ou 'profiles/'
     *
     * @var array<string, array<string, list<string>>>
     */
    public array $filters = [];
}
