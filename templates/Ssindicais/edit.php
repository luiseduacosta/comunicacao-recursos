<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Ssindicai $ssindicai
 */
?>
<div class="row mb-4 align-items-center">
    <div class="col-md-6 col-12">
        <a href="<?= $this->Url->build(['action' => 'view', $ssindicai->Id]) ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3 mb-2 small"><i class="fa-solid fa-arrow-left me-1"></i> Voltar ao Perfil</a>
        <h2 class="fw-bold text-dark mb-0"><i class="fa-solid fa-pen-to-square text-warning me-2"></i> Editar Seção: <?= h($ssindicai->Secao_sindical) ?></h2>
    </div>
</div>

<div class="card main-card shadow-sm border-0">
    <div class="card-body p-4 p-md-5">
        <?= $this->Form->create($ssindicai, ['class' => 'needs-validation']) ?>
        <div class="row g-4">
            
            <div class="col-md-4 col-12">
                <label for="Secao_sindical" class="form-label fw-semibold text-secondary">Sigla da Seção <span class="text-danger">*</span></label>
                <?= $this->Form->control('Secao_sindical', [
                    'label' => false,
                    'required' => true,
                    'class' => 'form-control bg-light py-2',
                    'placeholder' => 'Ex: ADCEFET-RJ'
                ]) ?>
            </div>

            <div class="col-md-8 col-12">
                <label for="Secao_sindical_extenso" class="form-label fw-semibold text-secondary">Nome por Extenso</label>
                <?= $this->Form->control('Secao_sindical_extenso', [
                    'label' => false,
                    'class' => 'form-control bg-light py-2',
                    'placeholder' => 'Ex: Associação dos Docentes do CEFET-RJ'
                ]) ?>
            </div>

            <div class="col-md-4 col-12">
                <label for="Estado" class="form-label fw-semibold text-secondary">Estado (UF)</label>
                <?= $this->Form->control('Estado', [
                    'label' => false,
                    'class' => 'form-control bg-light py-2',
                    'placeholder' => 'Ex: RJ'
                ]) ?>
            </div>

            <div class="col-md-4 col-12">
                <label for="Regional" class="form-label fw-semibold text-secondary">Regional</label>
                <?= $this->Form->control('Regional', [
                    'label' => false,
                    'class' => 'form-control bg-light py-2',
                    'placeholder' => 'Ex: Rio de Janeiro'
                ]) ?>
            </div>

            <div class="col-md-4 col-12">
                <label for="Setor" class="form-label fw-semibold text-secondary">Setor</label>
                <?= $this->Form->control('Setor', [
                    'label' => false,
                    'class' => 'form-control bg-light py-2',
                    'placeholder' => 'Ex: F'
                ]) ?>
            </div>

            <hr class="my-4 text-muted opacity-25">
            <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-circle-nodes text-primary me-2"></i> Canais de Comunicação</h5>

            <div class="col-md-6 col-12">
                <label for="Site" class="form-label fw-semibold text-secondary">Website URL</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-secondary"><i class="fa-solid fa-globe"></i></span>
                    <?= $this->Form->control('Site', [
                        'label' => false,
                        'class' => 'form-control bg-light border-start-0 ps-0 py-2',
                        'placeholder' => 'www.secao.org.br',
                        'templates' => ['inputContainer' => '{{content}}']
                    ]) ?>
                </div>
            </div>

            <div class="col-md-6 col-12">
                <label for="Pulsefeed" class="form-label fw-semibold text-secondary">Pulsefeed / RSS</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-secondary"><i class="fa-solid fa-rss"></i></span>
                    <?= $this->Form->control('Pulsefeed', [
                        'label' => false,
                        'class' => 'form-control bg-light border-start-0 ps-0 py-2',
                        'placeholder' => '+ ou -',
                        'templates' => ['inputContainer' => '{{content}}']
                    ]) ?>
                </div>
            </div>

            <div class="col-md-6 col-12">
                <label for="Facebook" class="form-label fw-semibold text-secondary">Facebook Link</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-secondary" style="color: #1877f2 !important;"><i class="fa-brands fa-facebook"></i></span>
                    <?= $this->Form->control('Facebook', [
                        'label' => false,
                        'class' => 'form-control bg-light border-start-0 ps-0 py-2',
                        'placeholder' => 'https://facebook.com/secao',
                        'templates' => ['inputContainer' => '{{content}}']
                    ]) ?>
                </div>
            </div>

            <div class="col-md-6 col-12">
                <label for="Youtube" class="form-label fw-semibold text-secondary">YouTube Link</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-secondary text-danger"><i class="fa-brands fa-youtube"></i></span>
                    <?= $this->Form->control('Youtube', [
                        'label' => false,
                        'class' => 'form-control bg-light border-start-0 ps-0 py-2',
                        'placeholder' => 'https://youtube.com/c/secao',
                        'templates' => ['inputContainer' => '{{content}}']
                    ]) ?>
                </div>
            </div>

            <div class="col-12">
                <label for="Observacoes" class="form-label fw-semibold text-secondary">Observações / Notas</label>
                <?= $this->Form->control('Observacoes', [
                    'label' => false,
                    'type' => 'textarea',
                    'class' => 'form-control bg-light py-2',
                    'placeholder' => 'Notas gerais sobre a comunicação da seção sindical...',
                    'rows' => 4
                ]) ?>
            </div>

            <div class="col-12 d-flex justify-content-end gap-3 mt-5">
                <a href="<?= $this->Url->build(['action' => 'view', $ssindicai->Id]) ?>" class="btn btn-outline-secondary rounded-pill px-4 py-2">Cancelar</a>
                <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-semibold shadow-sm hover-up"><i class="fa-solid fa-floppy-disk me-1"></i> Salvar Alterações</button>
            </div>
        </div>
        <?= $this->Form->end() ?>
    </div>
</div>

<style>
    .form-control:focus, .form-select:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.25rem rgba(13,110,253,.12);
        background-color: #ffffff !important;
    }
    .input-group-text {
        border-color: #dee2e6;
    }
    .hover-up {
        transition: all 0.2s ease-in-out;
    }
    .hover-up:hover {
        transform: translateY(-1.5px);
    }
</style>
