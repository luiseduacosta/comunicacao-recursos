<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Ssindicai $ssindicai
 */
?>
<div class="row mb-4 align-items-center">
    <div class="col-md-6 col-12">
        <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3 mb-2 small"><i class="fa-solid fa-arrow-left me-1"></i> Voltar à Lista</a>
        <h2 class="fw-bold text-dark mb-0">Perfil da Seção</h2>
    </div>
    <div class="col-md-6 col-12 text-md-end mt-3 mt-md-0">
        <a href="<?= $this->Url->build(['action' => 'edit', $ssindicai->Id]) ?>" class="btn btn-warning rounded-pill px-4 me-2 shadow-sm hover-up">
            <i class="fa-solid fa-pen-to-square me-1"></i> Editar Seção
        </a>
        <a href="<?= $this->Url->build(['controller' => 'Historicos', 'action' => 'add', $ssindicai->Id]) ?>" class="btn btn-primary rounded-pill px-4 shadow-sm hover-up">
            <i class="fa-solid fa-clock-rotate-left me-1"></i> Novo Histórico
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Core metadata & contact card -->
    <div class="col-lg-5 col-12">
        <div class="card main-card shadow-sm border-0 mb-4 py-2">
            <div class="card-body p-4 text-center">
                <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-circle p-4 mb-3" style="width: 80px; height: 80px;">
                    <i class="fa-solid fa-building-columns fa-2x"></i>
                </div>
                <h3 class="fw-bold text-dark mb-1"><?= h($ssindicai->Secao_sindical) ?></h3>
                <p class="text-muted small mb-3"><?= h($ssindicai->Secao_sindical_extenso ?: 'Nome por extenso não cadastrado') ?></p>
                <div class="d-flex justify-content-center gap-2 mb-2">
                    <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-10 px-3 py-2 fw-semibold">Estado: <?= h($ssindicai->Estado ?: '-') ?></span>
                    <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-10 px-3 py-2 fw-semibold">Setor: <?= h($ssindicai->Setor ?: '-') ?></span>
                </div>
                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-10 px-3 py-2 fw-semibold w-100 d-block mt-2">Regional: <?= h($ssindicai->Regional ?: '-') ?></span>
            </div>
        </div>

        <!-- Infrastructure & Social Card -->
        <div class="card main-card shadow-sm border-0 mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-circle-nodes text-primary me-2"></i> Canais Digitais</h5>
            </div>
            <div class="card-body p-4">
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex align-items-center border-bottom pb-2">
                        <div class="icon-box bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="fa-solid fa-globe"></i>
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <small class="text-muted d-block small">Website</small>
                            <?php if (!empty($ssindicai->Site)): ?>
                                <a href="http://<?= h(str_replace(['http://', 'https://'], '', $ssindicai->Site)) ?>" target="_blank" rel="noopener" class="text-decoration-none fw-semibold text-truncate d-block small"><?= h($ssindicai->Site) ?></a>
                            <?php else: ?>
                                <span class="text-muted small">Não cadastrado</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="d-flex align-items-center border-bottom pb-2">
                        <div class="icon-box bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; color: #1877f2 !important;">
                            <i class="fa-brands fa-facebook"></i>
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <small class="text-muted d-block small">Facebook</small>
                            <?php if (!empty($ssindicai->Facebook)): ?>
                                <a href="<?= h($ssindicai->Facebook) ?>" target="_blank" rel="noopener" class="text-decoration-none fw-semibold text-truncate d-block small"><?= h($ssindicai->Facebook) ?></a>
                            <?php else: ?>
                                <span class="text-muted small">Não cadastrado</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="d-flex align-items-center border-bottom pb-2">
                        <div class="icon-box bg-light text-danger rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="fa-brands fa-youtube"></i>
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <small class="text-muted d-block small">YouTube</small>
                            <?php if (!empty($ssindicai->Youtube)): ?>
                                <a href="<?= h($ssindicai->Youtube) ?>" target="_blank" rel="noopener" class="text-decoration-none fw-semibold text-truncate d-block small"><?= h($ssindicai->Youtube) ?></a>
                            <?php else: ?>
                                <span class="text-muted small">Não cadastrado</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="d-flex align-items-center">
                        <div class="icon-box bg-light text-success rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="fa-solid fa-rss"></i>
                        </div>
                        <div class="flex-grow-1">
                            <small class="text-muted d-block small">Pulsefeed / RSS</small>
                            <span class="fw-semibold text-dark small"><?= h($ssindicai->Pulsefeed ?: 'Não cadastrado') ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notes Card -->
        <div class="card main-card shadow-sm border-0">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h5 class="fw-bold text-dark mb-0"><i class="fa-regular fa-comment-dots text-primary me-2"></i> Observações</h5>
            </div>
            <div class="card-body p-4 pt-3">
                <p class="text-secondary small mb-0 bg-light p-3 rounded-3" style="min-height: 100px;">
                    <?= nl2br(h($ssindicai->Observacoes ?: 'Nenhuma observação ou nota cadastrada para esta seção.')) ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Right Column: Historical Statistics & Event Logs -->
    <div class="col-lg-7 col-12">
        <div class="card main-card shadow-sm border-0 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-history text-primary me-2"></i> Histórico de Eventos / Eleições</h5>
            </div>
            <div class="card-body p-4 pt-3">
                <?php if (!empty($ssindicai->historicos)): ?>
                    <div class="timeline">
                        <?php foreach ($ssindicai->historicos as $hist): ?>
                            <div class="timeline-item border-start border-primary border-2 ps-4 pb-4 position-relative">
                                <!-- Dot badge -->
                                <div class="timeline-dot bg-primary rounded-circle border border-white border-3 position-absolute" style="width: 14px; height: 14px; left: -8px; top: 4px;"></div>
                                
                                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-2">
                                    <h6 class="fw-bold text-dark mb-0">
                                        <span class="badge bg-primary me-2 px-2.5 py-1.5"><?= h($hist->ano) ?></span>
                                        <?= h($hist->evento) ?>
                                    </h6>
                                    <span class="text-muted small fw-semibold"><i class="fa-solid fa-users me-1 text-secondary"></i> Quantidade: <strong class="text-dark"><?= h($hist->quantidade) ?></strong></span>
                                </div>
                                <p class="text-muted small bg-light p-2.5 rounded-3 mb-0">
                                    <i class="fa-regular fa-comments me-1 opacity-75"></i> <?= h($hist->observacoes ?: 'Sem observações adicionais.') ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <div class="text-muted my-4">
                            <i class="fa-solid fa-history fa-3x mb-3 text-secondary opacity-25"></i>
                            <h6 class="fw-semibold">Nenhum evento histórico cadastrado</h6>
                            <p class="small text-muted mb-3">Esta seção sindical ainda não possui registros de eleições ou eventos cadastrados.</p>
                            <a href="<?= $this->Url->build(['controller' => 'Historicos', 'action' => 'add', $ssindicai->Id]) ?>" class="btn btn-sm btn-primary rounded-pill px-4"><i class="fa-solid fa-plus me-1"></i> Cadastrar Primeiro Registro</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
    .icon-box {
        color: #495057;
        font-size: 1.1rem;
    }
    .timeline-item:last-child {
        border-start: none !important;
        padding-bottom: 0 !important;
    }
    .hover-up {
        transition: all 0.2s ease-in-out;
    }
    .hover-up:hover {
        transform: translateY(-1.5px);
    }
</style>