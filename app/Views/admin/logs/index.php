<?= $this->extend('layouts/base') ?>

<?= $this->section('content') ?>

<!-- Cabeçalho da página de listagem de logs -->
<div class="page-header">
    <h1 class="page-title">Logs do Sistema</h1>
    <div class="page-actions">
        <a href="<?= site_url('admin/imoveis') ?>" class="btn btn-light">← Voltar para Imóveis</a>
    </div>
</div>

<!-- Exibe mensagens de sucesso/erro vindas da sessão -->
<?php if ($msg = session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= esc($msg) ?></div>
<?php endif; ?>
<?php if ($msg = session()->getFlashdata('error')): ?>
    <div class="alert alert-error"><?= esc($msg) ?></div>
<?php endif; ?>

<?php // Verifica se há logs para exibir ?>
<?php if (empty($logs)): ?>
    <!-- Mensagem quando não há logs -->
    <div class="empty-state">
        <p>Nenhum log encontrado.</p>
    </div>
<?php else: ?>
    <!-- Tabela com lista de logs -->
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Data/Hora</th>
                    <th>Usuário</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
                <?php // Loop para exibir cada log na tabela ?>
                <?php foreach ($logs as $log): ?>
                    <tr>
                        <td><?= esc($log['id']) ?></td>
                        <td>
                            <?php 
                            try {
                                // Tenta parse da data do banco
                                // Primeiro tenta como se estivesse em America/Sao_Paulo (logs novos)
                                $time = \CodeIgniter\I18n\Time::parse($log['data_hora'], 'America/Sao_Paulo');
                                echo esc($time->format('d/m/Y H:i:s'));
                            } catch (\Exception $e) {
                                // Se falhar, tenta como UTC e converte (logs antigos)
                                try {
                                    $time = \CodeIgniter\I18n\Time::parse($log['data_hora'], 'UTC');
                                    $time->setTimezone('America/Sao_Paulo');
                                    echo esc($time->format('d/m/Y H:i:s'));
                                } catch (\Exception $e2) {
                                    // Último fallback - mostra a data original formatada
                                    $dt = new \DateTime($log['data_hora'], new \DateTimeZone('UTC'));
                                    $dt->setTimezone(new \DateTimeZone('America/Sao_Paulo'));
                                    echo esc($dt->format('d/m/Y H:i:s'));
                                }
                            }
                            ?>
                        </td>
                        <td>
                            <?php if ($log['usuario_nome']): ?>
                                <?= esc($log['usuario_nome']) ?>
                                <?php if ($log['usuario_email']): ?>
                                    <br><small style="color: #666;"><?= esc($log['usuario_email']) ?></small>
                                <?php endif; ?>
                            <?php else: ?>
                                <span style="color: #999;">Sistema</span>
                            <?php endif; ?>
                        </td>
                        <td><?= esc($log['acao']) ?></td>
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

