<?= $this->extend('layouts/base') ?>

<?= $this->section('content') ?>

<!-- Cabeçalho da página com título do imóvel e botão de voltar -->
<div class="page-header">
    <h1 class="page-title"><?= esc($imovel['titulo']) ?></h1>
    <a href="<?= site_url('imoveis') ?>" class="btn btn-light">← Voltar</a>
</div>

<!-- Layout principal: galeria à esquerda e informações à direita -->
<div class="form-row">
    <!-- Seção de galeria de fotos (lado esquerdo) -->
    <div style="flex: 2;">
        <?php if (!empty($galeria)): ?>
            <?php // Primeira foto da galeria é exibida como imagem principal ?>
            <?php $capa = $galeria[0]; ?>
            <div style="margin-bottom: 1.5rem;">
                <img src="<?= base_url($capa['caminho'].$capa['nome_arquivo']) ?>" alt="<?= esc($imovel['titulo']) ?>" style="width: 100%; max-width: 800px; height: auto; border-radius: var(--border-radius); box-shadow: var(--shadow-md);">
            </div>
            <?php // Se houver mais de uma foto, exibe grid com todas elas ?>
            <?php if (count($galeria) > 1): ?>
                <div class="photos-grid">
                    <?php foreach ($galeria as $g): ?>
                        <div class="photo-item">
                            <img src="<?= base_url($g['caminho'].$g['nome_arquivo']) ?>" alt="Foto">
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <!-- Placeholder quando não há imagens disponíveis -->
            <div class="card-image" style="margin-bottom: 1.5rem;">
                <div class="card-image-placeholder">Sem imagem</div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Seção de informações do imóvel (lado direito) -->
    <div style="flex: 1;">
        <div class="card">
            <div class="card-body">
                <!-- Exibição do preço: verifica a finalidade do imóvel primeiro -->
                <!-- Para aluguel: mostra preco_aluguel /mês -->
                <!-- Para venda: mostra preco_venda -->
                <!-- Isso evita que imóveis de aluguel com preco_venda zerado mostrem preço zero -->
                <div class="card-price" style="font-size: 2rem; margin-bottom: 1.5rem;">
                    <?php if ($imovel['finalidade']==='aluguel' && !empty($imovel['preco_aluguel'])): ?>
                        R$ <?= number_format($imovel['preco_aluguel'], 2, ',', '.') ?> /mês
                    <?php elseif (!empty($imovel['preco_venda'])): ?>
                        R$ <?= number_format($imovel['preco_venda'], 2, ',', '.') ?>
                    <?php endif; ?>
                </div>

                <!-- Informações básicas do imóvel -->
                <div class="card-meta" style="flex-direction: column; gap: 0.75rem; margin-bottom: 1.5rem;">
                    <div><strong>Finalidade:</strong> <?= esc(ucfirst($imovel['finalidade'])) ?></div>
                    <div><strong>Status:</strong> <?= esc(ucfirst($imovel['status'])) ?></div>
                    <div><strong>Tipo:</strong> <?= esc($imovel['tipo_nome'] ?? 'N/A') ?></div>
                    <div><strong>Bairro:</strong> <?= esc(($imovel['bairro_cidade'] ?? '').' - '.($imovel['bairro_nome'] ?? '').' ('.($imovel['bairro_estado'] ?? '').')') ?></div>
                </div>

                <!-- Características físicas do imóvel (dormitórios, banheiros, etc.) -->
                <div class="card-meta" style="flex-direction: column; gap: 0.5rem; padding-top: 1rem; border-top: 1px solid var(--border-color);">
                    <div><strong>Dormitórios:</strong> <?= esc($imovel['dormitorios'] ?? 0) ?></div>
                    <div><strong>Banheiros:</strong> <?= esc($imovel['banheiros'] ?? 0) ?></div>
                    <div><strong>Vagas:</strong> <?= esc($imovel['garagem'] ?? 0) ?></div>
                    <?php // Área total só é exibida se estiver preenchida ?>
                    <?php if (!empty($imovel['area_total'])): ?>
                        <div><strong>Área Total:</strong> <?= esc($imovel['area_total']) ?> m²</div>
                    <?php endif; ?>
                    <?php // Área construída só é exibida se estiver preenchida ?>
                    <?php if (!empty($imovel['area_construida'])): ?>
                        <div><strong>Área Construída:</strong> <?= esc($imovel['area_construida']) ?> m²</div>
                    <?php endif; ?>
                </div>

                <!-- Endereço completo do imóvel (exibido apenas se estiver preenchido) -->
                <?php if (!empty($imovel['endereco'])): ?>
                    <div style="margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid var(--border-color);">
                        <div><strong>Endereço:</strong></div>
                        <div style="color: var(--text-light);">
                            <?= esc(($imovel['endereco'] ?? '').', '.($imovel['numero'] ?? '').($imovel['complemento'] ? ' - '.$imovel['complemento'] : '')) ?><br>
                            <?= esc($imovel['bairro_nome'].' - '.$imovel['bairro_cidade'].'/'.$imovel['bairro_estado']) ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Seção de descrição do imóvel (exibida apenas se houver descrição) -->
<?php if (!empty($imovel['descricao'])): ?>
    <div class="card" style="margin-top: 2rem;">
        <div class="card-body">
            <h2 style="margin-bottom: 1rem; font-size: 1.5rem;">Descrição</h2>
            <div style="white-space: pre-line; line-height: 1.8; color: var(--text-color);"><?= nl2br(esc($imovel['descricao'])) ?></div>
        </div>
    </div>
<?php endif; ?>

<!-- Seção de características do imóvel (exibida apenas se houver características) -->
<?php if (!empty($imovel['caracteristicas'])): ?>
    <div class="card" style="margin-top: 1.5rem;">
        <div class="card-body">
            <h2 style="margin-bottom: 1rem; font-size: 1.5rem;">Características</h2>
            <div style="white-space: pre-line; line-height: 1.8; color: var(--text-color);"><?= nl2br(esc($imovel['caracteristicas'])) ?></div>
        </div>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
