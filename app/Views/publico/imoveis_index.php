<?= $this->extend('layouts/base') ?>

<?= $this->section('content') ?>

<!-- Cabeçalho da página de listagem de imóveis -->
<div class="page-header">
    <h1 class="page-title">Imóveis Disponíveis</h1>
</div>

<!-- Seção de filtros para buscar imóveis -->
<div class="filters">
    <form method="get" id="filters-form" class="filters-grid">
        <!-- Filtro de finalidade (venda/aluguel) -->
        <div class="form-group">
            <label class="form-label">Finalidade</label>
            <select name="finalidade" class="form-select">
                <option value="">Todas</option>
                <option value="venda" <?= ($finalidade==='venda')?'selected':''; ?>>Venda</option>
                <option value="aluguel" <?= ($finalidade==='aluguel')?'selected':''; ?>>Aluguel</option>
            </select>
        </div>

        <!-- Filtro de tipo de imóvel -->
        <div class="form-group">
            <label class="form-label">Tipo</label>
            <select name="tipo" class="form-select">
                <option value="">Todos</option>
                <?php // Lista todos os tipos de imóveis disponíveis ?>
                <?php foreach ($tipos as $t): ?>
                    <option value="<?= esc($t['id']) ?>" <?= ($tipoId==$t['id'])?'selected':''; ?>><?= esc($t['nome']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Filtro de bairro -->
        <div class="form-group">
            <label class="form-label">Bairro</label>
            <select name="bairro" class="form-select">
                <option value="">Todos</option>
                <?php // Lista todos os bairros disponíveis com formato: Cidade - Nome (Estado) ?>
                <?php foreach ($bairros as $b): ?>
                    <option value="<?= esc($b['id']) ?>" <?= ($bairroId==$b['id'])?'selected':''; ?>>
                        <?= esc($b['cidade'].' - '.$b['nome'].' ('.$b['estado'].')') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Filtro de preço mínimo -->
        <div class="form-group">
            <label class="form-label">Preço Mínimo</label>
            <input type="number" step="0.01" name="preco_min" class="form-control" placeholder="R$ 0,00" value="<?= esc($precoMin) ?>">
        </div>

        <!-- Filtro de preço máximo -->
        <div class="form-group">
            <label class="form-label">Preço Máximo</label>
            <input type="number" step="0.01" name="preco_max" class="form-control" placeholder="R$ 0,00" value="<?= esc($precoMax) ?>">
        </div>

        <!-- Filtro de status (vazio/ocupado) -->
        <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="">Todos</option>
                <option value="vazio" <?= ($status==='vazio')?'selected':''; ?>>Vazio</option>
                <option value="ocupado" <?= ($status==='ocupado')?'selected':''; ?>>Ocupado</option>
            </select>
        </div>

        <!-- Campo de busca textual (título ou descrição) -->
        <div class="form-group">
            <label class="form-label">Buscar</label>
            <input type="text" name="q" class="form-control" placeholder="Título ou descrição" value="<?= esc($q) ?>">
        </div>

        <!-- Checkbox para filtrar apenas imóveis em destaque -->
        <div class="form-group">
            <label class="form-label">&nbsp;</label>
            <div class="form-check">
                <input type="checkbox" name="destaque" value="1" id="destaque" <?= $destaque==='1'?'checked':''; ?> class="form-check-input">
                <label for="destaque" class="form-check-label">Apenas destaques</label>
            </div>
        </div>
    </form>

    <!-- Botões de ação dos filtros -->
    <div class="filters-actions">
        <button type="submit" form="filters-form" class="btn btn-primary">Filtrar</button>
        <a href="<?= site_url('imoveis') ?>" class="btn btn-light">Limpar Filtros</a>
    </div>
</div>

<?php // Verifica se há imóveis para exibir ?>
<?php if (empty($imoveis)): ?>
    <!-- Mensagem quando não há imóveis encontrados -->
    <div class="empty-state">
        <p>Nenhum imóvel encontrado com os filtros selecionados.</p>
        <a href="<?= site_url('imoveis') ?>" class="btn btn-primary">Ver Todos os Imóveis</a>
    </div>
<?php else: ?>
    <!-- Grid de cards com os imóveis -->
    <div class="cards-grid">
        <?php // Loop para exibir cada imóvel em um card ?>
        <?php foreach ($imoveis as $i): ?>
            <div class="card">
                <!-- Imagem de capa do imóvel -->
                <div class="card-image">
                    <?php 
                    // Busca a foto de capa do imóvel no array de capas
                    $capa = $capas[$i['id']] ?? null;
                    if (!empty($capa) && !empty($capa['caminho']) && !empty($capa['nome_arquivo'])): 
                    ?>
                        <img src="<?= base_url($capa['caminho'].$capa['nome_arquivo']) ?>" alt="<?= esc($i['titulo']) ?>">
                        <?php // Exibe badge de destaque se o imóvel estiver marcado como destaque ?>
                        <?php if ((int)($i['destaque'] ?? 0) === 1): ?>
                            <span class="card-badge">⭐ Destaque</span>
                        <?php endif; ?>
                    <?php else: ?>
                        <!-- Placeholder quando não há imagem -->
                        <div class="card-image-placeholder">Sem imagem</div>
                    <?php endif; ?>
                </div>
                <!-- Corpo do card com informações do imóvel -->
                <div class="card-body">
                    <h3 class="card-title"><?= esc($i['titulo']) ?></h3>
                    <div class="card-meta">
                        <span><?= esc($i['finalidade']) === 'venda' ? 'Venda' : 'Aluguel' ?></span>
                        <span>•</span>
                        <span><?= esc($i['tipo_nome'] ?? 'N/A') ?></span>
                    </div>
                    <!-- Preço do imóvel: verifica finalidade primeiro para exibir preço correto -->
                    <div class="card-price">
                        <?php if ($i['finalidade']==='aluguel' && !empty($i['preco_aluguel'])): ?>
                            R$ <?= number_format($i['preco_aluguel'], 2, ',', '.') ?> /mês
                        <?php elseif (!empty($i['preco_venda'])): ?>
                            R$ <?= number_format($i['preco_venda'], 2, ',', '.') ?>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- Rodapé do card com botão para ver detalhes -->
                <div class="card-footer">
                    <a href="<?= site_url('imovel/'.$i['id']) ?>" class="btn btn-primary" style="flex: 1;">Ver Detalhes</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Paginação dos resultados (se houver múltiplas páginas) -->
    <?php if (isset($pager)): ?>
        <div class="pagination">
            <?= $pager->links() ?>
        </div>
    <?php endif; ?>
<?php endif; ?>

<?= $this->endSection() ?>
