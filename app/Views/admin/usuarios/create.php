<?= $this->extend('layouts/base') ?>

<?= $this->section('content') ?>

<!-- Cabeçalho da página de criação de usuário -->
<div class="page-header">
    <h1 class="page-title">Criar Novo Usuário</h1>
    <a href="<?= site_url('admin/usuarios') ?>" class="btn btn-light">← Voltar</a>
</div>

<!-- Exibe erros de validação (se houver) -->
<?php if ($errors = session('errors')): ?>
    <div class="alert alert-error">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- Formulário de criação de usuário -->
<form method="post" action="<?= site_url('admin/usuarios') ?>" style="max-width: 600px;">
    <?= csrf_field() ?>
    
    <div class="card">
        <div class="card-body">
            <!-- Campo: Nome do usuário (obrigatório) -->
            <div class="form-group">
                <label class="form-label">Nome *</label>
                <input type="text" name="nome" class="form-control" value="<?= esc(old('nome')) ?>" required>
            </div>

            <!-- Campo: E-mail (obrigatório) -->
            <div class="form-group">
                <label class="form-label">E-mail *</label>
                <input type="email" name="email" class="form-control" value="<?= esc(old('email')) ?>" required>
            </div>

            <!-- Campo: Senha (obrigatório, mínimo 6 caracteres) -->
            <div class="form-group">
                <label class="form-label">Senha *</label>
                <input type="password" name="senha" class="form-control" required minlength="6">
                <small style="color: var(--text-light); display: block; margin-top: 0.5rem;">Mínimo de 6 caracteres</small>
            </div>

            <!-- Campo: Tipo de usuário (admin ou corretor) -->
            <div class="form-group">
                <label class="form-label">Tipo *</label>
                <select name="tipo" class="form-select" required>
                    <option value="">Selecione...</option>
                    <option value="admin" <?= old('tipo') === 'admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="corretor" <?= old('tipo') === 'corretor' ? 'selected' : '' ?>>Corretor</option>
                </select>
            </div>

            <!-- Botões de ação do formulário -->
            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">Criar Usuário</button>
                <a href="<?= site_url('admin/usuarios') ?>" class="btn btn-light">Cancelar</a>
            </div>
        </div>
    </div>
</form>

<?= $this->endSection() ?>
