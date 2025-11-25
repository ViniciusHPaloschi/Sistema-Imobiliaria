<?= $this->extend('layouts/base') ?>

<?= $this->section('content') ?>

<!-- Cabeçalho da página de gerenciamento de fotos do imóvel (corretor) -->
<div class="page-header">
    <h1 class="page-title">Fotos do Imóvel #<?= esc($imovel_id) ?></h1>
    <a href="<?= site_url('corretor/imoveis') ?>" class="btn btn-light">← Voltar</a>
</div>

<!-- Exibe mensagens de sucesso/erro vindas da sessão -->
<?php if ($msg = session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= esc($msg) ?></div>
<?php endif; ?>
<?php if ($msg = session()->getFlashdata('error')): ?>
    <div class="alert alert-error"><?= esc($msg) ?></div>
<?php endif; ?>
<!-- Exibe erros de validação (se houver) -->
<?php if ($errs = session('errors')): ?>
    <div class="alert alert-error">
        <ul>
            <?php foreach ($errs as $e): ?>
                <li><?= esc($e) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- Card com formulário para enviar novas fotos -->
<div class="card" style="margin-bottom: 2rem;">
    <div class="card-body">
        <h2 style="margin-bottom: 1rem; font-size: 1.25rem; color: var(--dark-color);">Enviar Novas Fotos</h2>
        <!-- Formulário de upload de fotos (multipart/form-data é necessário para upload de arquivos) -->
        <form method="post" action="<?= site_url('corretor/imoveis/'.$imovel_id.'/fotos') ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <!-- Campo de seleção de arquivos (permite múltiplos arquivos) -->
            <div class="form-group">
                <label class="form-label">Selecionar Fotos</label>
                <input type="file" name="fotos[]" multiple accept=".jpg,.jpeg,.png,.webp" class="form-control">
                <small style="color: var(--text-light); display: block; margin-top: 0.5rem;">
                    Você pode selecionar múltiplas fotos. Formatos aceitos: JPG, PNG, WEBP (máx 4MB cada)
                </small>
            </div>
            <button type="submit" class="btn btn-primary">Enviar Fotos</button>
        </form>
    </div>
</div>

<?php // Verifica se há fotos cadastradas ?>
<?php if (empty($fotos)): ?>
    <!-- Mensagem quando não há fotos cadastradas -->
    <div class="empty-state">
        <p>Nenhuma foto cadastrada para este imóvel.</p>
    </div>
<?php else: ?>
    <!-- Grid com todas as fotos do imóvel -->
    <div class="photos-grid">
        <?php // Loop para exibir cada foto no grid ?>
        <?php foreach ($fotos as $f): ?>
            <div class="photo-item">
                <!-- Exibe a imagem -->
                <img src="<?= base_url($f['caminho'].$f['nome_arquivo']) ?>" alt="Foto">
                <div style="text-align: center;">
                    <?php // Verifica se a foto é a capa ?>
                    <?php if ((int)$f['capa'] === 1): ?>
                        <!-- Badge indicando que é a foto de capa -->
                        <span class="photo-badge">CAPA</span>
                    <?php else: ?>
                        <!-- Formulário para definir esta foto como capa -->
                        <form method="post" action="<?= site_url('corretor/imoveis/'.$imovel_id.'/fotos/'.$f['id'].'/capa') ?>" style="margin-bottom: 0.5rem;">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-warning btn-sm">Definir como Capa</button>
                        </form>
                    <?php endif; ?>
                    <!-- Formulário para remover foto -->
                    <form method="post" action="<?= site_url('corretor/imoveis/'.$imovel_id.'/fotos/'.$f['id'].'/delete') ?>">
                        <?= csrf_field() ?>
                        <button type="submit" onclick="return confirm('Tem certeza que deseja remover esta foto?')" class="btn btn-danger btn-sm">Remover</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
