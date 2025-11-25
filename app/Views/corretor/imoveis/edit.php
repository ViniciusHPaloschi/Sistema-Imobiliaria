<?= $this->extend('layouts/base') ?>

<?= $this->section('content') ?>

<!-- Cabeçalho da página de edição de imóvel (corretor) -->
<div class="page-header">
    <h1 class="page-title">Editar Imóvel</h1>
    <a href="<?= site_url('corretor/imoveis') ?>" class="btn btn-light">← Voltar</a>
</div>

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

<!-- Formulário de edição de imóvel (corretor - não permite alterar responsável) -->
<form method="post" action="<?= site_url('corretor/imoveis/'.$imovel['id']) ?>" style="max-width: 900px;">
    <?= csrf_field() ?>
    
    <!-- Campo: Título do imóvel (carrega valor existente) -->
    <div class="form-group">
        <label class="form-label">Título *</label>
        <input type="text" name="titulo" class="form-control" value="<?= esc($imovel['titulo']) ?>" required>
    </div>

    <!-- Campo: Descrição (carrega valor existente) -->
    <div class="form-group">
        <label class="form-label">Descrição</label>
        <textarea name="descricao" class="form-control" rows="4"><?= esc($imovel['descricao'] ?? '') ?></textarea>
    </div>

    <!-- Linha com Finalidade e Status -->
    <div class="form-row">
        <!-- Campo: Finalidade (carrega valor existente) -->
        <div class="form-group">
            <label class="form-label">Finalidade *</label>
            <select name="finalidade" class="form-select" required>
                <option value="aluguel" <?= $imovel['finalidade']==='aluguel'?'selected':''; ?>>Aluguel</option>
                <option value="venda" <?= $imovel['finalidade']==='venda'?'selected':''; ?>>Venda</option>
            </select>
        </div>

        <!-- Campo: Status (carrega valor existente) -->
        <div class="form-group">
            <label class="form-label">Status *</label>
            <select name="status" class="form-select" required>
                <option value="vazio" <?= $imovel['status']==='vazio'?'selected':''; ?>>Vazio</option>
                <option value="ocupado" <?= $imovel['status']==='ocupado'?'selected':''; ?>>Ocupado</option>
            </select>
        </div>
    </div>

    <!-- Linha com Tipo de Imóvel e Bairro -->
    <div class="form-row">
        <!-- Campo: Tipo de Imóvel (carrega valor existente) -->
        <div class="form-group">
            <label class="form-label">Tipo de Imóvel *</label>
            <select name="tipo_imovel_id" class="form-select" required>
                <?php // Lista todos os tipos de imóveis com o selecionado baseado no valor existente ?>
                <?php foreach ($tipos as $t): ?>
                    <option value="<?= esc($t['id']) ?>" <?= (string)$t['id']===(string)$imovel['tipo_imovel_id']?'selected':''; ?>><?= esc($t['nome']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Campo: Bairro (carrega valor existente) -->
        <div class="form-group">
            <label class="form-label">Bairro *</label>
            <select name="bairro_id" class="form-select" required>
                <?php // Lista todos os bairros com o selecionado baseado no valor existente ?>
                <?php foreach ($bairros as $b): ?>
                    <option value="<?= esc($b['id']) ?>" <?= (string)$b['id']===(string)$imovel['bairro_id']?'selected':''; ?>><?= esc($b['cidade'].' - '.$b['nome'].' ('.$b['estado'].')') ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <!-- Linha com Preços de Venda e Aluguel -->
    <div class="form-row">
        <!-- Campo: Preço de Venda (carrega valor existente) -->
        <div class="form-group">
            <label class="form-label">Preço de Venda (R$)</label>
            <input type="number" step="0.01" name="preco_venda" class="form-control" value="<?= esc($imovel['preco_venda'] ?? '') ?>" placeholder="0.00">
        </div>

        <!-- Campo: Preço de Aluguel (carrega valor existente) -->
        <div class="form-group">
            <label class="form-label">Preço de Aluguel (R$)</label>
            <input type="number" step="0.01" name="preco_aluguel" class="form-control" value="<?= esc($imovel['preco_aluguel'] ?? '') ?>" placeholder="0.00">
        </div>
    </div>

    <!-- Linha com Dormitórios, Banheiros e Vagas -->
    <div class="form-row">
        <!-- Campo: Dormitórios (carrega valor existente) -->
        <div class="form-group">
            <label class="form-label">Dormitórios</label>
            <input type="number" name="dormitorios" class="form-control" value="<?= esc($imovel['dormitorios'] ?? '') ?>" min="0">
        </div>

        <!-- Campo: Banheiros (carrega valor existente) -->
        <div class="form-group">
            <label class="form-label">Banheiros</label>
            <input type="number" name="banheiros" class="form-control" value="<?= esc($imovel['banheiros'] ?? '') ?>" min="0">
        </div>

        <!-- Campo: Vagas na Garagem (carrega valor existente) -->
        <div class="form-group">
            <label class="form-label">Vagas na Garagem</label>
            <input type="number" name="garagem" class="form-control" value="<?= esc($imovel['garagem'] ?? '') ?>" min="0">
        </div>
    </div>

    <!-- Linha com Área Total e Área Construída -->
    <div class="form-row">
        <!-- Campo: Área Total (carrega valor existente) -->
        <div class="form-group">
            <label class="form-label">Área Total (m²)</label>
            <input type="number" step="0.01" name="area_total" class="form-control" value="<?= esc($imovel['area_total'] ?? '') ?>" placeholder="0.00">
        </div>

        <!-- Campo: Área Construída (carrega valor existente) -->
        <div class="form-group">
            <label class="form-label">Área Construída (m²)</label>
            <input type="number" step="0.01" name="area_construida" class="form-control" value="<?= esc($imovel['area_construida'] ?? '') ?>" placeholder="0.00">
        </div>
    </div>

    <!-- Linha com Endereço, Número e Complemento -->
    <div class="form-row">
        <!-- Campo: Endereço (carrega valor existente) -->
        <div class="form-group" style="flex: 2;">
            <label class="form-label">Endereço</label>
            <input type="text" name="endereco" class="form-control" value="<?= esc($imovel['endereco'] ?? '') ?>">
        </div>

        <!-- Campo: Número (carrega valor existente) -->
        <div class="form-group">
            <label class="form-label">Número</label>
            <input type="text" name="numero" class="form-control" value="<?= esc($imovel['numero'] ?? '') ?>">
        </div>

        <!-- Campo: Complemento (carrega valor existente) -->
        <div class="form-group">
            <label class="form-label">Complemento</label>
            <input type="text" name="complemento" class="form-control" value="<?= esc($imovel['complemento'] ?? '') ?>">
        </div>
    </div>

    <!-- Campo: Características Adicionais (carrega valor existente) -->
    <div class="form-group">
        <label class="form-label">Características Adicionais</label>
        <textarea name="caracteristicas" class="form-control" rows="4" placeholder="Ex: Piscina, área gourmet, jardim..."><?= esc($imovel['caracteristicas'] ?? '') ?></textarea>
    </div>

    <!-- Checkbox: Marcar como Destaque (carrega valor existente) -->
    <div class="form-group">
        <div class="form-check">
            <input type="checkbox" name="destaque" value="1" id="destaque" <?= ((int)$imovel['destaque']===1)?'checked':''; ?> class="form-check-input">
            <label for="destaque" class="form-check-label">Marcar como Destaque</label>
        </div>
    </div>

    <!-- Botões de ação do formulário -->
    <div style="display: flex; gap: 1rem; margin-top: 2rem;">
        <button type="submit" class="btn btn-primary">Atualizar Imóvel</button>
        <a href="<?= site_url('corretor/imoveis') ?>" class="btn btn-light">Cancelar</a>
    </div>
</form>

<?= $this->endSection() ?>
