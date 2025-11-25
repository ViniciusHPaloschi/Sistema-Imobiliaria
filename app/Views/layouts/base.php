<!DOCTYPE html>
<html lang="pt-br">
<head>
    <!-- Metadados básicos da página -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Título dinâmico da página (permite customização por view filha) -->
    <title><?= isset($title) ? esc($title) . ' - ' : '' ?>Dreams Home</title>
    
    <!-- Carrega o CSS principal do sistema -->
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    
    <!-- Permite adicionar CSS extra em páginas específicas -->
    <?= isset($extra_css) ? $extra_css : '' ?>
</head>
<body>
    <!-- Cabeçalho da aplicação (pode ser ocultado via variável $hide_header) -->
    <?php if (!isset($hide_header) || !$hide_header): ?>
    <header class="header">
        <div class="header-content">
            <!-- Logo da aplicação com link para página inicial -->
            <a href="<?= site_url('/') ?>" class="logo">
                🏠 Dreams Home
            </a>
            <div class="header-actions">
                <?php // Verifica se o usuário está logado para exibir informações de sessão ?>
                <?php if (session()->get('logged_in')): ?>
                    <!-- Informações do usuário logado -->
                    <div class="user-info">
                        <span class="user-name"><?= esc(session()->get('user_nome')) ?></span>
                        <span class="user-name" style="opacity: 0.7;">(<?= esc(session()->get('user_tipo')) ?>)</span>
                    </div>
                    <!-- Link para logout -->
                    <a href="<?= site_url('logout') ?>" class="btn btn-light btn-sm">Sair</a>
                <?php else: ?>
                    <!-- Link para login quando não autenticado -->
                    <a href="<?= site_url('login') ?>" class="btn btn-light btn-sm">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </header>
    <?php endif; ?>

    <!-- Conteúdo principal: onde as views filhas renderizam seu conteúdo -->
    <main class="container">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Rodapé da aplicação (pode ser ocultado via variável $hide_footer) -->
    <?php if (!isset($hide_footer) || !$hide_footer): ?>
    <footer class="footer">
        <div class="footer-content">
            <p>&copy; <?= date('Y') ?> Dreams Home. Todos os direitos reservados.</p>
        </div>
    </footer>
    <?php endif; ?>

    <!-- Permite adicionar JavaScript extra em páginas específicas -->
    <?= isset($extra_js) ? $extra_js : '' ?>
</body>
</html>

