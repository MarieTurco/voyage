<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\TripsCity $tripsCity
 * @var \Cake\Collection\CollectionInterface|string[] $cities
 * @var \Cake\Collection\CollectionInterface|string[] $trips
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Trips Cities'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="tripsCities form content">
            <?= $this->Form->create($tripsCity) ?>
            <fieldset>
                <legend><?= __('Add Trips City') ?></legend>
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
