<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Historico> $historicos
 */
?>
<div class="row mb-4 align-items-center">
    <div class="col-md-6 col-12">
        <h2 class="fw-bold text-dark mb-1"><i class="fa-solid fa-history text-primary me-2"></i> Histórico de Registros</h2>
        <p class="text-muted mb-0">Gerencie todos os eventos e estatísticas das seções sindicais.</p>
    </div>
    <div class="col-md-6 col-12 text-md-end mt-3 mt-md-0">
        <a href="<?= $this->Url->build(['action' => 'add']) ?>" class="btn btn-primary rounded-pill px-4 shadow-sm hover-up">
            <i class="fa-solid fa-plus me-1"></i> Novo Registro Histórico
        </a>
    </div>
</div>

<div class="card main-card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light py-3">
                    <tr class="text-secondary small fw-bold">
                        <th class="ps-4 py-3" style="width: 10%"><?= $this->Paginator->sort('id', 'ID') ?></th>
                        <th class="py-3" style="width: 25%"><?= $this->Paginator->sort('ssindical_id', 'Seção Sindical') ?></th>
                        <th class="py-3" style="width: 15%"><?= $this->Paginator->sort('ano', 'Ano') ?></th>
                        <th class="py-3" style="width: 20%"><?= $this->Paginator->sort('evento', 'Evento') ?></th>
                        <th class="py-3" style="width: 15%"><?= $this->Paginator->sort('quantidade', 'Quantidade') ?></th>
                        <th class="pe-4 py-3 text-end" style="width: 15%">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($historicos->count() > 0): ?>
                        <?php foreach ($historicos as $historico): ?>
                            <tr class="hover-row">
                                <td class="ps-4 fw-semibold text-muted">#<?= h($historico->id) ?></td>
                                <td class="fw-bold text-dark">
                                    <?php if ($historico->hasValue('ssindical')): ?>
                                        <a href="<?= $this->Url->build(['controller' => 'Ssindicais', 'action' => 'view', $historico->ssindical->Id]) ?>" class="text-decoration-none text-primary"><i class="fa-regular fa-building me-1 opacity-75"></i> <?= h($historico->ssindical->Secao_sindical) ?></a>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-10 px-2.5 py-1.5 fw-semibold"><?= h($historico->ano) ?></span></td>
                                <td class="text-secondary small"><?= h($historico->evento) ?></td>
                                <td><strong class="text-dark"><i class="fa-solid fa-users me-1 text-secondary opacity-50"></i> <?= h($historico->quantidade) ?></strong></td>
                                <td class="pe-4 text-end">
                                    <div class="btn-group shadow-sm border rounded-pill bg-white overflow-hidden">
                                        <a href="<?= $this->Url->build(['action' => 'edit', $historico->id]) ?>" class="btn btn-link btn-sm text-warning px-3 py-1 border-0" title="Editar"><i class="fa-solid fa-pen-to-square"></i></a>
                                        <?= $this->Form->postLink(
                                            '<i class="fa-solid fa-trash-can"></i>',
                                            ['action' => 'delete', $historico->id],
                                            [
                                                'confirm' => __('Deseja realmente excluir este registro histórico?'),
                                                'escape' => false,
                                                'class' => 'btn btn-link btn-sm text-danger px-3 py-1 border-0 border-start',
                                                'title' => 'Excluir'
                                            ]
                                        ) ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted my-3">
                                    <i class="fa-regular fa-folder-open fa-3x mb-3 text-secondary opacity-50"></i>
                                    <h5 class="fw-semibold">Nenhum registro histórico encontrado</h5>
                                    <p class="small text-muted mb-0">Crie um novo registro histórico para começar.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($this->Paginator->hasPage(2)): ?>
            <div class="card-footer bg-white border-0 py-3 px-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <span class="text-muted small">
                    <?= $this->Paginator->counter(__('Mostrando {{start}} a {{end}} de {{count}} registros')) ?>
                </span>
                <nav aria-label="Page navigation">
                    <ul class="pagination pagination-sm mb-0">
                        <?= $this->Paginator->first('<i class="fa-solid fa-angles-left"></i>', ['escape' => false, 'class' => 'page-item', 'link' => ['class' => 'page-link']]) ?>
                        <?= $this->Paginator->prev('<i class="fa-solid fa-angle-left"></i>', ['escape' => false, 'class' => 'page-item', 'link' => ['class' => 'page-link']]) ?>
                        <?= $this->Paginator->numbers(['class' => 'page-item', 'link' => ['class' => 'page-link'], 'modulus' => 4]) ?>
                        <?= $this->Paginator->next('<i class="fa-solid fa-angle-right"></i>', ['escape' => false, 'class' => 'page-item', 'link' => ['class' => 'page-link']]) ?>
                        <?= $this->Paginator->last('<i class="fa-solid fa-angles-right"></i>', ['escape' => false, 'class' => 'page-item', 'link' => ['class' => 'page-link']]) ?>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .hover-row {
        transition: background-color 0.15s ease-in-out;
    }
    .hover-row:hover {
        background-color: rgba(13,110,253,0.02) !important;
    }
    .btn-link:hover {
        background-color: rgba(0,0,0,0.03);
    }
    .hover-up {
        transition: all 0.2s ease-in-out;
    }
    .hover-up:hover {
        transform: translateY(-1.5px);
    }
    .page-item .page-link {
        color: #495057;
        border-color: #dee2e6;
    }
    .page-item.active .page-link {
        background-color: #0d6efd;
        border-color: #0d6efd;
        color: #fff;
    }
</style>