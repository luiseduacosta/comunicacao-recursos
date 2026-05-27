<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Ssindicai> $ssindicais
 * @var array $regionals
 * @var array $estados
 * @var array $setores
 * @var string $search
 * @var string $regional
 * @var string $estado
 * @var string $setor
 */
?>
<div class="row mb-4 align-items-center">
    <div class="col-md-6 col-12">
        <h2 class="fw-bold text-dark mb-1"><i class="fa-solid fa-list-check text-primary me-2"></i>Seções Sindicais</h2>
        <p class="text-muted mb-0">Gerencie e visualize as informações de comunicação das seções membros.</p>
    </div>
    <div class="col-md-6 col-12 text-md-end mt-3 mt-md-0">
        <a href="<?= $this->Url->build(['action' => 'add']) ?>" class="btn btn-primary rounded-pill px-4 me-2 shadow-sm hover-up">
            <i class="fa-solid fa-plus me-1"></i> Nova Seção
        </a>
        <a href="<?= $this->Url->build(['action' => 'index', '?' => array_merge($this->request->getQueryParams(), ['export' => 'csv'])]) ?>" class="btn btn-outline-success rounded-pill px-4 shadow-sm hover-up">
            <i class="fa-solid fa-file-csv me-1"></i> Exportar CSV
        </a>
    </div>
</div>

<!-- Filters Card -->
<div class="card main-card shadow-sm border-0 mb-4">
    <div class="card-body p-4">
        <?= $this->Form->create(null, ['type' => 'get', 'class' => 'row g-3']) ?>
        
        <div class="col-md-4 col-12">
            <label for="q" class="form-label fw-semibold text-secondary">Pesquisa Geral</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-secondary"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input type="text" name="q" id="q" class="form-control bg-light border-start-0 ps-0" placeholder="Sigla, nome, observações..." value="<?= h($search) ?>">
            </div>
        </div>

        <div class="col-md-2 col-6">
            <label for="regional" class="form-label fw-semibold text-secondary">Regional</label>
            <select name="regional" id="regional" class="form-select bg-light">
                <option value="">Todas</option>
                <?php foreach ($regionals as $r): ?>
                    <option value="<?= h($r) ?>" <?= $regional === $r ? 'selected' : '' ?>><?= h($r) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-2 col-6">
            <label for="estado" class="form-label fw-semibold text-secondary">Estado (UF)</label>
            <select name="estado" id="estado" class="form-select bg-light">
                <option value="">Todos</option>
                <?php foreach ($estados as $est): ?>
                    <option value="<?= h($est) ?>" <?= $estado === $est ? 'selected' : '' ?>><?= h($est) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-2 col-6">
            <label for="setor" class="form-label fw-semibold text-secondary">Setor</label>
            <select name="setor" id="setor" class="form-select bg-light">
                <option value="">Todos</option>
                <?php foreach ($setores as $s): ?>
                    <option value="<?= h($s) ?>" <?= $setor === $s ? 'selected' : '' ?>><?= h($s) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-2 col-6 d-flex align-items-end gap-2">
            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold rounded-3"><i class="fa-solid fa-filter me-1"></i>Filtrar</button>
            <?php if (!empty($search) || !empty($regional) || !empty($estado) || !empty($setor)): ?>
                <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-outline-secondary py-2 px-3 rounded-3" title="Limpar Filtros"><i class="fa-solid fa-filter-circle-xmark"></i></a>
            <?php endif; ?>
        </div>

        <?= $this->Form->end() ?>
    </div>
</div>

<!-- Grid / Table Card -->
<div class="card main-card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light py-3">
                    <tr class="text-secondary small fw-bold">
                        <th class="ps-4 py-3" style="width: 10%"><?= $this->Paginator->sort('Id', 'ID') ?></th>
                        <th class="py-3" style="width: 15%"><?= $this->Paginator->sort('Secao_sindical', 'Sigla') ?></th>
                        <th class="py-3" style="width: 30%"><?= $this->Paginator->sort('Secao_sindical_extenso', 'Nome por Extenso') ?></th>
                        <th class="py-3" style="width: 10%"><?= $this->Paginator->sort('Estado', 'UF') ?></th>
                        <th class="py-3" style="width: 15%"><?= $this->Paginator->sort('Regional', 'Regional') ?></th>
                        <th class="py-3" style="width: 10%"><?= $this->Paginator->sort('Setor', 'Setor') ?></th>
                        <th class="pe-4 py-3 text-end" style="width: 10%">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($ssindicais->count() > 0): ?>
                        <?php foreach ($ssindicais as $ssindicai): ?>
                            <tr class="hover-row">
                                <td class="ps-4 fw-semibold text-muted">#<?= h($ssindicai->Id) ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-2 fw-bold" style="width: 38px; height: 38px; font-size: 0.85rem;">
                                            <?= h(substr($ssindicai->Secao_sindical, 0, 3)) ?>
                                        </div>
                                        <span class="fw-bold text-dark"><?= h($ssindicai->Secao_sindical) ?></span>
                                    </div>
                                </td>
                                <td class="text-secondary small"><?= h($ssindicai->Secao_sindical_extenso ?: '-') ?></td>
                                <td><span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-10 fw-semibold px-2.5 py-1.5"><?= h($ssindicai->Estado ?: '-') ?></span></td>
                                <td class="text-secondary small"><?= h($ssindicai->Regional ?: '-') ?></td>
                                <td><span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-10 fw-semibold px-2.5 py-1.5"><?= h($ssindicai->Setor ?: '-') ?></span></td>
                                <td class="pe-4 text-end">
                                    <div class="btn-group shadow-sm border rounded-pill bg-white overflow-hidden">
                                        <a href="<?= $this->Url->build(['action' => 'view', $ssindicai->Id]) ?>" class="btn btn-link btn-sm text-primary px-3 py-1 border-0" title="Ver Detalhes"><i class="fa-solid fa-eye"></i></a>
                                        <a href="<?= $this->Url->build(['action' => 'edit', $ssindicai->Id]) ?>" class="btn btn-link btn-sm text-warning px-3 py-1 border-0 border-start" title="Editar"><i class="fa-solid fa-pen-to-square"></i></a>
                                        <?= $this->Form->postLink(
                                            '<i class="fa-solid fa-trash-can"></i>',
                                            ['action' => 'delete', $ssindicai->Id],
                                            [
                                                'confirm' => __('Deseja realmente excluir a seção {0}?', $ssindicai->Secao_sindical),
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
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted my-3">
                                    <i class="fa-regular fa-folder-open fa-3x mb-3 text-secondary opacity-50"></i>
                                    <h5 class="fw-semibold">Nenhuma seção sindical encontrada</h5>
                                    <p class="small text-muted mb-0">Tente ajustar seus critérios de busca ou crie uma nova seção.</p>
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