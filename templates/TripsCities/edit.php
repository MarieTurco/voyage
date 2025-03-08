<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\TripsCity $tripsCity
 * @var string[]|\Cake\Collection\CollectionInterface $cities
 * @var string[]|\Cake\Collection\CollectionInterface $trips
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $tripsCity->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $tripsCity->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Trips Cities'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="tripsCities form content">
            <?= $this->Form->create($tripsCity) ?>
            <fieldset>
                <legend><?= __('Edit Trips City') ?></legend>
                <?php
                    echo $this->Form->control('city_id', ['options' => $cities]);
                    echo $this->Form->control('trip_id', ['options' => $trips]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Enregistrer')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
