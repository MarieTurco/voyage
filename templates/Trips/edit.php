<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Trip $trip
 * @var string[]|\Cake\Collection\CollectionInterface $users
 * @var string[]|\Cake\Collection\CollectionInterface $cities
 */
?>
<div class="row">
    <div class="column column-80">
        <div class="trips form content">
            <?= $this->Form->create($trip) ?>
            <fieldset>
                <legend><?= __('Modifier le voyage:') ?></legend>
                <?php
                echo $this->Form->control('user_id', [
                    'value' => $currentUser->id,
                    'readonly' => true,
                    'type' => 'hidden'
                ]);

                echo $this->Form->control('username', [
                    'value' => $currentUser->username,
                    'readonly' => true,
                ]);
                echo $this->Form->control('title');

                echo $this->Form->control('cities._ids', [
                    'label' => __('Villes'),
                    'options' => $cities,
                    'type' => 'select',
                    'multiple' => 'checkbox'
                ]);                ?>
            </fieldset>
            <?= $this->Form->button(__('Enregistrer')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
