<?= $this->extend('layouts/base') ?>

<?= $this->section('content') ?>

<!-- Cabeçalho da página de listagem de tipos de imóveis -->
<div class="page-header">
    <h1 class="page-title">Tipos de Imóveis</h1>
    <a href="<?= site_url('admin/imoveis') ?>" class="btn btn-light">← Voltar para Imóveis</a>
</div>

<!-- Botão para criar novo tipo -->
<div class="page-actions" style="margin-bottom: 1.5rem;">
    <a href="<?= site_url('admin/tipos/create') ?>" class="btn btn-primary">Novo Tipo</a>
</div>

<!-- Exibe mensagens de sucesso/erro vindas da sessão -->
<?php if ($msg = session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= esc($msg) ?></div>
<?php endif; ?>
<?php if ($msg = session()->getFlashdata('error')): ?>
    <div class="alert alert-error"><?= esc($msg) ?></div>
<?php endif; ?>

<?php // Verifica se há tipos de imóveis para exibir ?>
<?php if (empty($tipos)): ?>
    <!-- Mensagem quando não há tipos cadastrados -->
    <div class="empty-state">
        <p>Nenhum tipo de imóvel cadastrado.</p>
        <a href="<?= site_url('admin/tipos/create') ?>" class="btn btn-primary">Cadastrar primeiro tipo</a>
    </div>
<?php else: ?>
    <!-- Tabela com lista de tipos de imóveis -->
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php // Loop para exibir cada tipo na tabela ?>
                <?php foreach ($tipos as $t): ?>
                    <tr>
                        <td><strong><?= esc($t['nome']) ?></strong></td>
                        <td><?= esc($t['descricao'] ?? '-') ?></td>
                        <td>
                            <div class="table-actions">
                                <!-- Link para editar tipo -->
                                <a href="<?= site_url('admin/tipos/'.$t['id'].'/edit') ?>" class="btn btn-primary btn-sm">Editar</a>
                                <!-- Formulário para remover tipo -->
                                <form method="post" action="<?= site_url('admin/tipos/'.$t['id'].'/delete') ?>">
                                    <?= csrf_field() ?>
                                    <button type="submit" onclick="return confirm('Tem certeza que deseja remover este tipo?')" class="btn btn-danger btn-sm">Remover</button>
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
