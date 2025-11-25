<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>

<!-- Título e subtítulo da página de login -->
<h1 class="auth-title">Acesso ao Sistema</h1>
<p class="auth-subtitle">Faça login para continuar</p>

<!-- Exibe mensagens de erro (se houver) vindas da sessão -->
<?php if ($msg = session()->getFlashdata('error')): ?>
    <div class="alert alert-error"><?= esc($msg) ?></div>
<?php endif; ?>

<!-- Formulário de autenticação -->
<form method="post" action="<?= site_url('login') ?>">
    <?= csrf_field() // Proteção contra CSRF do CodeIgniter ?>
    
    <!-- Campo de e-mail -->
    <div class="form-group">
        <label class="form-label">E-mail</label>
        <input type="email" name="email" class="form-control" required autofocus>
    </div>
    
    <!-- Campo de senha -->
    <div class="form-group">
        <label class="form-label">Senha</label>
        <input type="password" name="senha" class="form-control" required>
    </div>
    
    <!-- Botão de submissão do formulário -->
    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Entrar</button>
</form>

<!-- Link para voltar à página inicial -->
<div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--border-color);">
    <a href="<?= site_url('/') ?>" style="color: var(--text-light); text-decoration: none;">← Voltar para página inicial</a>
</div>

<?= $this->endSection() ?>
