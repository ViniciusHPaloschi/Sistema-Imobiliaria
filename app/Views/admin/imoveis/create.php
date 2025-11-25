<?= $this->extend('layouts/base') ?>

<?= $this->section('content') ?>

<!-- Cabeçalho da página de criação de imóvel -->
<div class="page-header">
    <h1 class="page-title">Novo Imóvel</h1>
    <a href="<?= site_url('admin/imoveis') ?>" class="btn btn-light">← Voltar</a>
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

<!-- Formulário de criação de imóvel -->
<form method="post" action="<?= site_url('admin/imoveis') ?>" style="max-width: 900px;">
    <?= csrf_field() ?>
    
    <!-- Campo: Título do imóvel (obrigatório) -->
    <div class="form-group">
        <label class="form-label">Título *</label>
        <input type="text" name="titulo" class="form-control" value="<?= esc(old('titulo')) ?>" required>
    </div>

    <!-- Campo: Descrição do imóvel (opcional) -->
    <div class="form-group">
        <label class="form-label">Descrição</label>
        <textarea name="descricao" class="form-control" rows="4"><?= esc(old('descricao')) ?></textarea>
    </div>

    <!-- Linha com Finalidade e Status -->
    <div class="form-row">
        <!-- Campo: Finalidade (venda/aluguel) -->
        <div class="form-group">
            <label class="form-label">Finalidade *</label>
            <select name="finalidade" class="form-select" required>
                <option value="venda" <?= old('finalidade')==='venda'?'selected':''; ?>>Venda</option>
                <option value="aluguel" <?= old('finalidade')==='aluguel'?'selected':''; ?>>Aluguel</option>
            </select>
        </div>

        <!-- Campo: Status (vazio/ocupado) -->
        <div class="form-group">
            <label class="form-label">Status *</label>
            <select name="status" class="form-select" required>
                <option value="vazio" <?= old('status')==='vazio'?'selected':''; ?>>Vazio</option>
                <option value="ocupado" <?= old('status')==='ocupado'?'selected':''; ?>>Ocupado</option>
            </select>
        </div>
    </div>

    <!-- Linha com Tipo de Imóvel e Bairro -->
    <div class="form-row">
        <!-- Campo: Tipo de Imóvel -->
        <div class="form-group">
            <label class="form-label">Tipo de Imóvel *</label>
            <select name="tipo_imovel_id" class="form-select" required>
                <option value="">Selecione</option>
                <?php // Lista todos os tipos de imóveis disponíveis ?>
                <?php foreach ($tipos as $t): ?>
                    <option value="<?= esc($t['id']) ?>" <?= old('tipo_imovel_id')==$t['id']?'selected':''; ?>><?= esc($t['nome']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Campo: Bairro -->
        <div class="form-group">
            <label class="form-label">Bairro *</label>
            <select name="bairro_id" class="form-select" required>
                <option value="">Selecione</option>
                <?php // Lista todos os bairros disponíveis com formato: Cidade - Nome (Estado) ?>
                <?php foreach ($bairros as $b): ?>
                    <option value="<?= esc($b['id']) ?>" <?= old('bairro_id')==$b['id']?'selected':''; ?>>
                        <?= esc($b['cidade'].' - '.$b['nome'].' ('.$b['estado'].')') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <!-- Campo: Responsável (Corretor) -->
    <div class="form-group">
        <label class="form-label">Responsável (Corretor) *</label>
        <select name="usuario_id" class="form-select" required>
            <option value="">Selecione</option>
            <?php // Lista todos os usuários disponíveis ?>
            <?php foreach ($usuarios as $u): ?>
                <option value="<?= esc($u['id']) ?>" <?= old('usuario_id')==$u['id']?'selected':''; ?>><?= esc($u['nome']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- Linha com Preços de Venda e Aluguel -->
    <div class="form-row">
        <!-- Campo: Preço de Venda (opcional) -->
        <div class="form-group">
            <label class="form-label">Preço de Venda (R$)</label>
            <input type="number" step="0.01" name="preco_venda" class="form-control" value="<?= esc(old('preco_venda')) ?>" placeholder="0.00">
        </div>

        <!-- Campo: Preço de Aluguel (opcional) -->
        <div class="form-group">
            <label class="form-label">Preço de Aluguel (R$)</label>
            <input type="number" step="0.01" name="preco_aluguel" class="form-control" value="<?= esc(old('preco_aluguel')) ?>" placeholder="0.00">
        </div>
    </div>

    <!-- Linha com Dormitórios, Banheiros e Vagas -->
    <div class="form-row">
        <!-- Campo: Dormitórios -->
        <div class="form-group">
            <label class="form-label">Dormitórios</label>
            <input type="number" name="dormitorios" class="form-control" value="<?= esc(old('dormitorios')) ?>" min="0">
        </div>

        <!-- Campo: Banheiros -->
        <div class="form-group">
            <label class="form-label">Banheiros</label>
            <input type="number" name="banheiros" class="form-control" value="<?= esc(old('banheiros')) ?>" min="0">
        </div>

        <!-- Campo: Vagas na Garagem -->
        <div class="form-group">
            <label class="form-label">Vagas na Garagem</label>
            <input type="number" name="garagem" class="form-control" value="<?= esc(old('garagem')) ?>" min="0">
        </div>
    </div>

    <!-- Linha com Área Total e Área Construída -->
    <div class="form-row">
        <!-- Campo: Área Total -->
        <div class="form-group">
            <label class="form-label">Área Total (m²)</label>
            <input type="number" step="0.01" name="area_total" class="form-control" value="<?= esc(old('area_total')) ?>" placeholder="0.00">
        </div>

        <!-- Campo: Área Construída -->
        <div class="form-group">
            <label class="form-label">Área Construída (m²)</label>
            <input type="number" step="0.01" name="area_construida" class="form-control" value="<?= esc(old('area_construida')) ?>" placeholder="0.00">
        </div>
    </div>

    <!-- Linha com Endereço, Número e Complemento -->
    <div class="form-row">
        <!-- Campo: Endereço -->
        <div class="form-group" style="flex: 2;">
            <label class="form-label">Endereço</label>
            <input type="text" name="endereco" class="form-control" value="<?= esc(old('endereco')) ?>">
        </div>

        <!-- Campo: Número -->
        <div class="form-group">
            <label class="form-label">Número</label>
            <input type="text" name="numero" class="form-control" value="<?= esc(old('numero')) ?>">
        </div>

        <!-- Campo: Complemento -->
        <div class="form-group">
            <label class="form-label">Complemento</label>
            <input type="text" name="complemento" class="form-control" value="<?= esc(old('complemento')) ?>">
        </div>
    </div>

    <!-- Campo: Características Adicionais -->
    <div class="form-group">
        <label class="form-label">Características Adicionais</label>
        <textarea name="caracteristicas" class="form-control" rows="4" placeholder="Ex: Piscina, área gourmet, jardim..."><?= esc(old('caracteristicas')) ?></textarea>
    </div>

    <!-- Checkbox: Marcar como Destaque -->
    <div class="form-group">
        <div class="form-check">
            <input type="checkbox" name="destaque" value="1" id="destaque" <?= old('destaque')?'checked':''; ?> class="form-check-input">
            <label for="destaque" class="form-check-label">Marcar como Destaque</label>
        </div>
    </div>

    <!-- Botões de ação do formulário -->
    <div style="display: flex; gap: 1rem; margin-top: 2rem;">
        <button type="submit" class="btn btn-primary">Salvar Imóvel</button>
        <a href="<?= site_url('admin/imoveis') ?>" class="btn btn-light">Cancelar</a>
    </div>
</form>

<?= $this->endSection() ?>
