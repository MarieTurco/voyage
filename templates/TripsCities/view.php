<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\TripsCity $tripsCity
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Trips City'), ['action' => 'edit', $tripsCity->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Trips City'), ['action' => 'delete', $tripsCity->id], ['confirm' => __('Are you sure you want to delete # {0}?', $tripsCity->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Trips Cities'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Trips City'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="tripsCities view content">
            <h3><?= h($tripsCity->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('City') ?></th>
                    <td><?= $tripsCity->hasValue('city') ? $this->Html->link($tripsCity->city->name, ['controller' => 'Cities', 'action' => 'view', $tripsCity->city->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Trip') ?></th>
                    <td><?= $tripsCity->hasValue('trip') ? $this->Html->link($tripsCity->trip->title, ['controller' => 'Trips', 'action' => 'view', $tripsCity->trip->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($tripsCity->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($tripsCity->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($tripsCity->modified) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>