<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Historico $historico
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Historico'), ['action' => 'edit', $historico->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Historico'), ['action' => 'delete', $historico->id], ['confirm' => __('Are you sure you want to delete # {0}?', $historico->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Historicos'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Historico'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="historicos view content">
            <h3><?= h($historico->ano) ?></h3>
            <table>
                <tr>
                    <th><?= __('Ssindical') ?></th>
                    <td><?= $historico->hasValue('ssindical') ? $this->Html->link($historico->ssindical->Secao_sindical, ['controller' => 'Ssindicais', 'action' => 'view', $historico->ssindical->Id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Ano') ?></th>
                    <td><?= h($historico->ano) ?></td>
                </tr>
                <tr>
                    <th><?= __('Evento') ?></th>
                    <td><?= h($historico->evento) ?></td>
                </tr>
                <tr>
                    <th><?= __('Observacoes') ?></th>
                    <td><?= h($historico->observacoes) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($historico->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Quantidade') ?></th>
                    <td><?= $this->Number->format($historico->quantidade) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($historico->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($historico->modified) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>