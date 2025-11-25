<?= $this->extend('layouts/base') ?>

<?= $this->section('content') ?>

<!-- Cabeçalho da página de gerenciamento de usuários -->
<div class="page-header">
    <h1 class="page-title">Gerenciar Usuários</h1>
    <div class="page-actions">
        <a href="<?= site_url('admin/imoveis') ?>" class="btn btn-light">← Voltar para Imóveis</a>
        <a href="<?= site_url('admin/usuarios/create') ?>" class="btn btn-secondary">Novo Usuário</a>
    </div>
</div>

<!-- Exibe mensagens de sucesso/erro vindas da sessão -->
<?php if ($msg = session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= esc($msg) ?></div>
<?php endif; ?>
<?php if ($msg = session()->getFlashdata('error')): ?>
    <div class="alert alert-error"><?= esc($msg) ?></div>
<?php endif; ?>

<?php // Verifica se há usuários para exibir ?>
<?php if (empty($usuarios)): ?>
    <!-- Mensagem quando não há usuários cadastrados -->
    <div class="empty-state">
        <p>Nenhum usuário cadastrado.</p>
        <a href="<?= site_url('admin/usuarios/create') ?>" class="btn btn-primary">Cadastrar primeiro usuário</a>
    </div>
<?php else: ?>
    <!-- Tabela com lista de usuários -->
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Tipo</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php // Loop para exibir cada usuário na tabela ?>
                <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td><?= esc($u['id']) ?></td>
                        <td><?= esc($u['nome']) ?></td>
                        <td><?= esc($u['email']) ?></td>
                        <!-- Badge colorido conforme o tipo de usuário (admin/corretor) -->
                        <td><span style="padding: 0.25rem 0.75rem; background: <?= $u['tipo'] === 'admin' ? 'var(--primary-color)' : 'var(--secondary-color)'; ?>; color: white; border-radius: 20px; font-size: 0.75rem; font-weight: 600;"><?= esc(ucfirst($u['tipo'])) ?></span></td>
                        <td>
                            <div class="table-actions">
                                <!-- Link para editar usuário -->
                                <a href="<?= site_url('admin/usuarios/'.$u['id'].'/edit') ?>" class="btn btn-primary btn-sm">Editar</a>
                                <!-- Formulário para remover usuário -->
                                <form method="post" action="<?= site_url('admin/usuarios/'.$u['id'].'/delete') ?>">
                                    <?= csrf_field() ?>
                                    <button type="submit" onclick="return confirm('Tem certeza que deseja remover este usuário?')" class="btn btn-danger btn-sm">Remover</button>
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
