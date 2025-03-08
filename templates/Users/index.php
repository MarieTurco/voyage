<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\User> $users
 */
$currentUser = $this->request->getAttribute('identity');

?>
<div class="users index content">
    <?= $this->Html->link(__('Ajouter'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Users') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('#') ?></th>
                    <th><?= $this->Paginator->sort('Nom d\'utilisateur') ?></th>
                    <th><?= $this->Paginator->sort('Membre depuis') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= h($user->id) ?></td>
                    <td><?= h($user->username) ?></td>
                    <td><?= h($user->created->i18nFormat('EEEE d MMMM yyyy à HH:mm', 'Europe/Paris', 'fr_FR'))  ?></td>
                    <td class="actions">
                        <?= $this->Html->link('👁️', ['action' => 'view', $user->id]) ?>

                        <?php if(!empty($currentUser) && $currentUser->username === 'M@rie'): ?>
                            <?= $this->Html->link('✏️', ['action' => 'edit', $user->id]) ?>
                            <?= $this->Form->postLink('🗑️', ['action' => 'delete', $user->id], ['confirm' => __('Are you sure?')]) ?>
                        <?php endif?>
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
