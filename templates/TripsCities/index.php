<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\TripsCity> $tripsCities
 */
?>
<div class="tripsCities index content">
    <?= $this->Html->link(__('New Trips City'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Trips Cities') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('city_id') ?></th>
                    <th><?= $this->Paginator->sort('trip_id') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th><?= $this->Paginator->sort('modified') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tripsCities as $tripsCity): ?>
                <tr>
                    <td><?= $this->Number->format($tripsCity->id) ?></td>
                    <td><?= $tripsCity->hasValue('city') ? $this->Html->link($tripsCity->city->name, ['controller' => 'Cities', 'action' => 'view', $tripsCity->city->id]) : '' ?></td>
                    <td><?= $tripsCity->hasValue('trip') ? $this->Html->link($tripsCity->trip->title, ['controller' => 'Trips', 'action' => 'view', $tripsCity->trip->id]) : '' ?></td>
                    <td><?= h($tripsCity->created) ?></td>
                    <td><?= h($tripsCity->modified) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $tripsCity->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $tripsCity->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $tripsCity->id], ['confirm' => __('Are you sure you want to delete # {0}?', $tripsCity->id)]) ?>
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