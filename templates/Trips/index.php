<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Trip> $trips
 */

$currentUser = $this->request->getAttribute('identity');

?>
<div class="trips index content">
    <?php if(!empty($this->request->getAttribute('identity'))): ?>
        <?= $this->Html->link(__('Ajouter'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <?php endif ?>
    <h3><?= __('Voyages') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('#') ?></th>
                    <th><?= $this->Paginator->sort('Titre') ?></th>
                    <th><?= $this->Paginator->sort('Créateur') ?></th>
                    <th><?= $this->Paginator->sort('Date d\'enregistrement') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($trips as $trip): ?>
                <tr>
                    <td><?= $this->Number->format($trip->id) ?></td>
                    <td><?= h($trip->title) ?></td>
                    <td><?= $trip->hasValue('user') ? $this->Html->link($trip->user->username, ['controller' => 'Users', 'action' => 'view', $trip->user->id]) : '' ?></td>
                    <td><?= h($trip->created) ?></td>
                    <td class="actions">
                        <?= $this->Html->link('👁️', ['action' => 'view', $trip->id]) ?>
                        <?php if(!empty($currentUser) && $currentUser->username === $trip->user->username): ?>
                            <?= $this->Html->link('✏️', ['action' => 'edit', $trip->id]) ?>
                            <?= $this->Form->postLink('🗑️', ['action' => 'delete', $trip->id], ['confirm' => __('Are you sure you want to delete # {0}?', $trip->id)]) ?>
                        <?php endif ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>
