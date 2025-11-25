<?= $this->extend('layouts/base') ?>

<?php 
// Define a base da URL conforme o tipo de usuário (admin ou corretor)
$roleBase = (session()->get('user_tipo') === 'corretor') ? 'corretor' : 'admin'; 
$userTipo = session()->get('user_tipo');
?>

<?= $this->section('content') ?>

<!-- Cabeçalho da página de listagem de imóveis -->
<div class="page-header">
    <h1 class="page-title">Imóveis (<?= $roleBase === 'corretor' ? 'Corretor' : 'Admin' ?>)</h1>
    <div class="page-actions">
        <?php // Link para gerenciar usuários (apenas para admins) ?>
        <?php if ($userTipo === 'admin'): ?>
            <a href="<?= site_url('admin/usuarios') ?>" class="btn btn-secondary">Gerenciar Usuários</a>
            <a href="<?= site_url('admin/logs') ?>" class="btn btn-secondary">Logs do Sistema</a>
        <?php endif; ?>
    </div>
</div>

<!-- Botões de ação principais -->
<div class="page-actions" style="margin-bottom: 1.5rem;">
    <a href="<?= site_url($roleBase.'/imoveis/create') ?>" class="btn btn-primary">Novo Imóvel</a>
    <?php // Links de configuração (apenas para admins) ?>
    <?php if ($userTipo === 'admin'): ?>
        <a href="<?= site_url('admin/tipos') ?>" class="btn btn-info">Tipos de Imóveis</a>
        <a href="<?= site_url('admin/bairros') ?>" class="btn btn-info">Bairros</a>
    <?php endif; ?>
</div>

<!-- Exibe mensagens de sucesso/erro vindas da sessão -->
<?php if ($msg = session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= esc($msg) ?></div>
<?php endif; ?>
<?php if ($msg = session()->getFlashdata('error')): ?>
    <div class="alert alert-error"><?= esc($msg) ?></div>
<?php endif; ?>

<?php // Verifica se há imóveis para exibir ?>
<?php $isEmpty = empty($imoveis); ?>

<?php if ($isEmpty): ?>
    <!-- Mensagem quando não há imóveis cadastrados -->
    <div class="empty-state">
        <?php // Mensagem diferente para corretor e admin ?>
        <?php if ($userTipo === 'corretor'): ?>
            <p>Você ainda não possui imóveis cadastrados.</p>
            <a href="<?= site_url($roleBase.'/imoveis/create') ?>" class="btn btn-primary">Cadastrar meu primeiro imóvel</a>
        <?php else: ?>
            <p>Nenhum imóvel encontrado.</p>
            <a href="<?= site_url($roleBase.'/imoveis/create') ?>" class="btn btn-primary">Criar novo imóvel</a>
        <?php endif; ?>
    </div>
<?php else: ?>
    <!-- Tabela com lista de imóveis -->
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Finalidade</th>
                    <th>Status</th>
                    <th>Corretor</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php // Loop para exibir cada imóvel na tabela ?>
                <?php foreach ($imoveis as $i): ?>
                    <tr>
                        <td><?= esc($i['titulo']) ?></td>
                        <td><?= esc(ucfirst($i['finalidade'])) ?></td>
                        <td><?= esc(ucfirst($i['status'])) ?></td>
                        <td><?= esc($i['usuario_nome'] ?? 'N/A') ?></td>
                        <td>
                            <div class="table-actions">
                                <!-- Link para editar imóvel -->
                                <a href="<?= site_url($roleBase.'/imoveis/'.$i['id'].'/edit') ?>" class="btn btn-primary btn-sm">Editar</a>
                                <!-- Link para gerenciar fotos do imóvel -->
                                <a href="<?= site_url($roleBase.'/imoveis/'.$i['id'].'/fotos') ?>" class="btn btn-info btn-sm">Fotos</a>
                                <!-- Formulário para remover imóvel -->
                                <form method="post" action="<?= site_url($roleBase.'/imoveis/'.$i['id'].'/delete') ?>">
                                    <?= csrf_field() ?>
                                    <button type="submit" onclick="return confirm('Tem certeza que deseja remover este imóvel?')" class="btn btn-danger btn-sm">Remover</button>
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
