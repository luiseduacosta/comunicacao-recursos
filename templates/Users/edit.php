<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>
<div class="row mb-4 align-items-center">
    <div class="col-md-6 col-12">
        <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3 mb-2 small"><i class="fa-solid fa-arrow-left me-1"></i> Voltar à Lista</a>
        <h2 class="fw-bold text-dark mb-0"><i class="fa-solid fa-user-pen text-warning me-2"></i> Editar Administrador: <?= h($user->username) ?></h2>
    </div>
</div>

<div class="card main-card shadow-sm border-0">
    <div class="card-body p-4 p-md-5">
        <?= $this->Form->create($user, ['class' => 'needs-validation']) ?>
        <div class="row g-4">
            
            <div class="col-md-6 col-12">
                <label for="username" class="form-label fw-semibold text-secondary">Usuário <span class="text-danger">*</span></label>
                <?= $this->Form->control('username', [
                    'label' => false,
                    'required' => true,
                    'class' => 'form-control bg-light py-2',
                    'placeholder' => 'Nome de usuário'
                ]) ?>
            </div>

            <div class="col-md-6 col-12">
                <label for="role" class="form-label fw-semibold text-secondary">Função / Cargo <span class="text-danger">*</span></label>
                <?= $this->Form->control('role', [
                    'label' => false,
                    'required' => true,
                    'class' => 'form-control bg-light py-2',
                    'placeholder' => 'Ex: admin, editor, etc.'
                ]) ?>
            </div>

            <div class="col-md-6 col-12">
                <label for="password" class="form-label fw-semibold text-secondary">Senha (Deixe em branco para manter a atual)</label>
                <?= $this->Form->control('password', [
                    'label' => false,
                    'required' => false,
                    'type' => 'password',
                    'class' => 'form-control bg-light py-2',
                    'placeholder' => 'Digite a nova senha se desejar alterar'
                ]) ?>
            </div>

            <div class="col-12 d-flex justify-content-end gap-3 mt-5">
                <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-outline-secondary rounded-pill px-4 py-2">Cancelar</a>
                <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-semibold shadow-sm hover-up"><i class="fa-solid fa-floppy-disk me-1"></i> Salvar Alterações</button>
            </div>
        </div>
        <?= $this->Form->end() ?>
    </div>
</div>

<style>
    .form-control:focus {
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
