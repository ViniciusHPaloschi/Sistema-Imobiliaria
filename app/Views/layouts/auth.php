<!DOCTYPE html>
<html lang="pt-br">
<head>
    <!-- Metadados básicos da página -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Título dinâmico da página de autenticação -->
    <title><?= isset($title) ? esc($title) . ' - ' : '' ?>Login - Dreams Home</title>
    
    <!-- Carrega o CSS principal do sistema -->
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    
    <!-- Estilos específicos para páginas de autenticação -->
    <style>
        /* Background com gradiente para páginas de login */
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        /* Container centralizado para formulário de autenticação */
        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }
        /* Card branco com sombra para o formulário */
        .auth-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2);
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
        }
        /* Estilo do título de autenticação */
        .auth-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 0.5rem;
            text-align: center;
        }
        /* Estilo do subtítulo de autenticação */
        .auth-subtitle {
            text-align: center;
            color: var(--text-light);
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <!-- Container centralizado para exibição do formulário de autenticação -->
    <div class="auth-container">
        <div class="auth-card fade-in">
            <!-- Seção de conteúdo: renderiza o formulário de login -->
            <?= $this->renderSection('content') ?>
        </div>
    </div>
</body>
</html>

