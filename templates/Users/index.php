<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\User> $users
 */
?>
<div class="row mb-4 align-items-center">
    <div class="col-md-6 col-12">
        <h2 class="fw-bold text-dark mb-1"><i class="fa-solid fa-users-gear text-primary me-2"></i> Administradores</h2>
        <p class="text-muted mb-0">Gerencie as contas administrativas com privilégios de acesso ao sistema.</p>
    </div>
    <div class="col-md-6 col-12 text-md-end mt-3 mt-md-0">
        <a href="<?= $this->Url->build(['action' => 'add']) ?>" class="btn btn-primary rounded-pill px-4 shadow-sm hover-up">
            <i class="fa-solid fa-user-plus me-1"></i> Novo Administrador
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
                        <th class="py-3" style="width: 30%"><?= $this->Paginator->sort('username', 'Usuário') ?></th>
                        <th class="py-3" style="width: 20%"><?= $this->Paginator->sort('role', 'Função / Cargo') ?></th>
                        <th class="py-3" style="width: 25%"><?= $this->Paginator->sort('created', 'Criado em') ?></th>
                        <th class="pe-4 py-3 text-end" style="width: 15%">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr class="hover-row">
                            <td class="ps-4 fw-semibold text-muted">#<?= h($user->id) ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-2 fw-bold" style="width: 38px; height: 38px; font-size: 0.85rem;">
                                        <?= h(strtoupper(substr($user->username, 0, 2))) ?>
                                    </div>
                                    <span class="fw-bold text-dark"><?= h($user->username) ?></span>
                                </div>
                            </td>
                            <td><span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-10 fw-semibold px-2.5 py-1.5"><?= h($user->role) ?></span></td>
                            <td class="text-secondary small"><?= h($user->created ? $user->created->format('d/m/Y H:i') : '-') ?></td>
                            <td class="pe-4 text-end">
                                <div class="btn-group shadow-sm border rounded-pill bg-white overflow-hidden">
                                    <a href="<?= $this->Url->build(['action' => 'edit', $user->id]) ?>" class="btn btn-link btn-sm text-warning px-3 py-1 border-0" title="Editar"><i class="fa-solid fa-pen-to-square"></i></a>
                                    <?= $this->Form->postLink(
                                        '<i class="fa-solid fa-trash-can"></i>',
                                        ['action' => 'delete', $user->id],
                                        [
                                            'confirm' => __('Deseja realmente excluir o administrador {0}?', $user->username),
                                            'escape' => false,
                                            'class' => 'btn btn-link btn-sm text-danger px-3 py-1 border-0 border-start',
                                            'title' => 'Excluir'
                                        ]
                                    ) ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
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