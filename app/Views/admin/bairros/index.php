<?= $this->extend('layouts/base') ?>

<?= $this->section('content') ?>

<!-- Cabeçalho da página de listagem de bairros -->
<div class="page-header">
    <h1 class="page-title">Bairros</h1>
    <a href="<?= site_url('admin/imoveis') ?>" class="btn btn-light">← Voltar para Imóveis</a>
</div>

<!-- Formulário de busca de bairros -->
<div class="filters" style="margin-bottom: 1.5rem;">
    <form method="get" style="display: flex; gap: 1rem; align-items: flex-end; flex-wrap: wrap;">
        <div class="form-group" style="flex: 1; min-width: 250px; margin-bottom: 0;">
            <label class="form-label">Buscar</label>
            <input type="text" name="q" class="form-control" placeholder="Nome, cidade, estado ou CEP" value="<?= esc($q ?? '') ?>">
        </div>
        <button type="submit" class="btn btn-info">Buscar</button>
        <?php // Botão para limpar filtros (apenas se houver busca ativa) ?>
        <?php if (!empty($q)): ?>
            <a href="<?= site_url('admin/bairros') ?>" class="btn btn-light">Limpar</a>
        <?php endif; ?>
    </form>
</div>

<!-- Botão para criar novo bairro -->
<div class="page-actions" style="margin-bottom: 1.5rem;">
    <a href="<?= site_url('admin/bairros/create') ?>" class="btn btn-primary">Novo Bairro</a>
</div>

<!-- Exibe mensagens de sucesso/erro vindas da sessão -->
<?php if ($msg = session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= esc($msg) ?></div>
<?php endif; ?>
<?php if ($msg = session()->getFlashdata('error')): ?>
    <div class="alert alert-error"><?= esc($msg) ?></div>
<?php endif; ?>

<?php // Verifica se há bairros para exibir ?>
<?php if (empty($bairros)): ?>
    <!-- Mensagem quando não há bairros cadastrados -->
    <div class="empty-state">
        <p>Nenhum bairro encontrado.</p>
        <a href="<?= site_url('admin/bairros/create') ?>" class="btn btn-primary">Cadastrar primeiro bairro</a>
    </div>
<?php else: ?>
    <!-- Tabela com lista de bairros -->
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Cidade</th>
                    <th>Estado</th>
                    <th>CEP</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php // Loop para exibir cada bairro na tabela ?>
                <?php foreach ($bairros as $b): ?>
                    <tr>
                        <td><strong><?= esc($b['nome']) ?></strong></td>
                        <td><?= esc($b['cidade']) ?></td>
                        <td><?= esc($b['estado']) ?></td>
                        <td><?= esc($b['cep'] ?? '-') ?></td>
                        <td>
                            <div class="table-actions">
                                <!-- Link para editar bairro -->
                                <a href="<?= site_url('admin/bairros/'.$b['id'].'/edit') ?>" class="btn btn-primary btn-sm">Editar</a>
                                <!-- Formulário para remover bairro -->
                                <form method="post" action="<?= site_url('admin/bairros/'.$b['id'].'/delete') ?>">
                                    <?= csrf_field() ?>
                                    <button type="submit" onclick="return confirm('Tem certeza que deseja remover este bairro?')" class="btn btn-danger btn-sm">Remover</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Paginação dos resultados (se houver múltiplas páginas) -->
    <?php if (isset($pager)): ?>
        <div class="pagination">
            <?= $pager->links() ?>
        </div>
    <?php endif; ?>
<?php endif; ?>

<?= $this->endSection() ?>
