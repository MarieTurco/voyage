<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Trip $trip
 */

$currentUser = $this->request->getAttribute('identity');

?>
<div class="row">
    <div class="column column-80">
        <div class="trips view content">
            <h3><?= h($trip->title) ?></h3>
            <div class="related">
                <h4><?= __('Related Cities') ?></h4>
                <?php if (!empty($trip->cities)) : ?>
                    <table>
                        <thead>
                        <tr>
                            <th><?= __('Nom') ?></th>
                            <th><?= __('Date d\'ajout') ?></th>
                            <th><?= __('Actions') ?></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($trip->cities as $city) : ?>
                            <tr>
                                <td><?= h($city->name) ?></td>
                                <td><?= h($city->created->i18nFormat('EEEE d MMMM yyyy à HH:mm', 'Europe/Paris', 'fr_FR')) ?></td>
                                <td>
                                    <?= $this->Html->link('👁️', ['controller' => 'Cities', 'action' => 'view', $city->id]) ?>
                                    <?php if(!empty($currentUser) && $currentUser->username === $trip->user->username): ?>
                                        <?= $this->Form->postLink('🗑️', ['controller' => 'Trips', 'action' => 'removeCity', $trip->id, $city->id], ['confirm' => __('Are you sure?')]) ?>
                                    <?php endif ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else : ?>
                <p style="font-size: 0.9em; color: #888;">Aucune ville associée</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
