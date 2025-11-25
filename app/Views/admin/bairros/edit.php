<?= $this->extend('layouts/base') ?>

<?= $this->section('content') ?>

<!-- Cabeçalho da página de edição de bairro -->
<div class="page-header">
    <h1 class="page-title">Editar Bairro</h1>
    <a href="<?= site_url('admin/bairros') ?>" class="btn btn-light">← Voltar</a>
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

<!-- Formulário de edição de bairro (utiliza método PUT via CodeIgniter) -->
<form method="post" action="<?= site_url('admin/bairros/'.$bairro['id']) ?>" style="max-width: 600px;">
    <?= csrf_field() ?>
    
    <div class="card">
        <div class="card-body">
            <!-- Campo: Nome do bairro (carrega valor existente ou mantém valor anterior em caso de erro) -->
            <div class="form-group">
                <label class="form-label">Nome *</label>
                <input type="text" name="nome" class="form-control" value="<?= esc(old('nome', $bairro['nome'])) ?>" required>
            </div>

            <!-- Campo: Cidade (carrega valor existente ou mantém valor anterior em caso de erro) -->
            <div class="form-group">
                <label class="form-label">Cidade *</label>
                <input type="text" name="cidade" class="form-control" value="<?= esc(old('cidade', $bairro['cidade'])) ?>" required>
            </div>

            <!-- Linha com Estado e CEP lado a lado -->
            <div class="form-row">
                <!-- Campo: Estado (UF) com 2 caracteres (carrega valor existente ou mantém valor anterior em caso de erro) -->
                <div class="form-group">
                    <label class="form-label">Estado (UF) *</label>
                    <input type="text" name="estado" class="form-control" value="<?= esc(old('estado', $bairro['estado'])) ?>" maxlength="2" required style="text-transform: uppercase;">
                    <small style="color: var(--text-light); display: block; margin-top: 0.5rem;">Ex: SP, RJ, MG</small>
                </div>

                <!-- Campo: CEP (opcional) (carrega valor existente ou mantém valor anterior em caso de erro) -->
                <div class="form-group">
                    <label class="form-label">CEP</label>
                    <input type="text" name="cep" class="form-control" value="<?= esc(old('cep', $bairro['cep'])) ?>" maxlength="9">
                </div>
            </div>

            <!-- Botões de ação do formulário -->
            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">Atualizar</button>
                <a href="<?= site_url('admin/bairros') ?>" class="btn btn-light">Cancelar</a>
            </div>
        </div>
    </div>
</form>

<?= $this->endSection() ?>
