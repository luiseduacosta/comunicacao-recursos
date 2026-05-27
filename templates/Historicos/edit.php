<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Historico $historico
 * @var \Cake\Collection\CollectionInterface|string[] $ssindicals
 */
$ref = $this->request->getQuery('redirect_to_ssindicai');
?>
<div class="row mb-4 align-items-center">
    <div class="col-md-6 col-12">
        <?php if ($ref): ?>
            <a href="<?= $this->Url->build(['controller' => 'Ssindicais', 'action' => 'view', $historico->ssindical_id]) ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3 mb-2 small"><i class="fa-solid fa-arrow-left me-1"></i> Voltar ao Perfil</a>
        <?php else: ?>
            <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3 mb-2 small"><i class="fa-solid fa-arrow-left me-1"></i> Voltar à Lista</a>
        <?php endif; ?>
        <h2 class="fw-bold text-dark mb-0"><i class="fa-solid fa-pen-to-square text-warning me-2"></i> Editar Registro Histórico</h2>
    </div>
</div>

<div class="card main-card shadow-sm border-0">
    <div class="card-body p-4 p-md-5">
        <?= $this->Form->create($historico, ['class' => 'needs-validation']) ?>
        
        <?php if ($ref): ?>
            <input type="hidden" name="redirect_to_ssindicai" value="1">
        <?php endif; ?>

        <div class="row g-4">
            
            <div class="col-md-8 col-12">
                <label for="ssindical_id" class="form-label fw-semibold text-secondary">Seção Sindical <span class="text-danger">*</span></label>
                <?= $this->Form->control('ssindical_id', [
                    'label' => false,
                    'required' => true,
                    'options' => $ssindicals,
                    'class' => 'form-select bg-light py-2',
                    'empty' => 'Selecione a seção sindical...'
                ]) ?>
            </div>

            <div class="col-md-4 col-12">
                <label for="ano" class="form-label fw-semibold text-secondary">Ano <span class="text-danger">*</span></label>
                <?= $this->Form->control('ano', [
                    'label' => false,
                    'required' => true,
                    'type' => 'text',
                    'class' => 'form-control bg-light py-2',
                    'placeholder' => 'Ex: 2026',
                    'maxlength' => 4
                ]) ?>
            </div>

            <div class="col-md-8 col-12">
                <label for="evento" class="form-label fw-semibold text-secondary">Evento / Categoria <span class="text-danger">*</span></label>
                <?= $this->Form->control('evento', [
                    'label' => false,
                    'required' => true,
                    'type' => 'text',
                    'class' => 'form-control bg-light py-2',
                    'placeholder' => 'Ex: Eleição da Diretoria, Greve, etc.'
                ]) ?>
            </div>

            <div class="col-md-4 col-12">
                <label for="quantidade" class="form-label fw-semibold text-secondary">Quantidade / Estatística <span class="text-danger">*</span></label>
                <?= $this->Form->control('quantidade', [
                    'label' => false,
                    'required' => true,
                    'type' => 'number',
                    'class' => 'form-control bg-light py-2',
                    'placeholder' => 'Ex: 450'
                ]) ?>
            </div>

            <div class="col-12">
                <label for="observacoes" class="form-label fw-semibold text-secondary">Observações / Notas</label>
                <?= $this->Form->control('observacoes', [
                    'label' => false,
                    'type' => 'textarea',
                    'class' => 'form-control bg-light py-2',
                    'placeholder' => 'Detalhes adicionais sobre o evento ou estatística do ano...',
                    'rows' => 3
                ]) ?>
            </div>

            <div class="col-12 d-flex justify-content-end gap-3 mt-5">
                <?php if ($ref): ?>
                    <a href="<?= $this->Url->build(['controller' => 'Ssindicais', 'action' => 'view', $historico->ssindical_id]) ?>" class="btn btn-outline-secondary rounded-pill px-4 py-2">Cancelar</a>
                <?php else: ?>
                    <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-outline-secondary rounded-pill px-4 py-2">Cancelar</a>
                <?php endif; ?>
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
    .hover-up {
        transition: all 0.2s ease-in-out;
    }
    .hover-up:hover {
        transform: translateY(-1.5px);
    }
</style>
