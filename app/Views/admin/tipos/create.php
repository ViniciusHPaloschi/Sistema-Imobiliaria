<?= $this->extend('layouts/base') ?>

<?= $this->section('content') ?>

<!-- Cabeçalho da página de criação de tipo de imóvel -->
<div class="page-header">
    <h1 class="page-title">Novo Tipo</h1>
    <a href="<?= site_url('admin/tipos') ?>" class="btn btn-light">← Voltar</a>
</div>

<!-- Exibe erros de validação (se houver) -->
<?php if ($errors = session('errors')): ?>
    <div class="alert alert-error">
        <ul>
            <?php foreach ($errors as $e): ?>
                <li><?= esc($e) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- Formulário de criação de tipo de imóvel -->
<form method="post" action="<?= site_url('admin/tipos') ?>" style="max-width: 600px;">
    <?= csrf_field() ?>
    
    <div class="card">
        <div class="card-body">
            <!-- Campo: Nome do tipo (obrigatório) -->
            <div class="form-group">
                <label class="form-label">Nome *</label>
                <input type="text" name="nome" class="form-control" value="<?= esc(old('nome')) ?>" required>
            </div>

            <!-- Campo: Descrição do tipo (opcional) -->
            <div class="form-group">
                <label class="form-label">Descrição</label>
                <textarea name="descricao" class="form-control" rows="4"><?= esc(old('descricao')) ?></textarea>
            </div>

            <!-- Botões de ação do formulário -->
            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">Salvar</button>
                <a href="<?= site_url('admin/tipos') ?>" class="btn btn-light">Cancelar</a>
            </div>
        </div>
    </div>
</form>

<?= $this->endSection() ?>
