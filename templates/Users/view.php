<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
$currentUser = $this->request->getAttribute('identity');
?>
<div class="row">
    <div class="column column-80">
        <div class="users view content">
            <h3><?= h($user->username) ?></h3>
            <p><?= __('Membre depuis le ') . $user->created->format('d/m/Y') ?></p>

            <?php if (!empty($user->trips)) : ?>
                <h4><?= __('Voyages de ') . h($user->username) ?></h4>
                <table>
                    <thead>
                    <tr>
                        <th><?= __('Titre') ?></th>
                        <th><?= __('Villes') ?></th>
                        <th><?= __('Date de création') ?></th>
                        <th><?= __('Actions') ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($user->trips as $trip) : ?>
                        <tr>
                            <td><?= h($trip->title) ?></td>
                            <td>
                                <?php if (!empty($trip->trips_cities)) : ?>
                                    <ul style="margin: 5px 0; padding-left: 15px; font-size: 0.9em; color: #555;">
                                        <?php foreach ($trip->trips_cities as $cities) : ?>
                                            <li><?= h($cities->city->name) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php else : ?>
                                    <p style="font-size: 0.9em; color: #888;">Aucune ville associée</p>
                                <?php endif; ?>
                            </td>

                            <td><?= $trip->created->format('d/m/Y') ?></td>
                            <td>
                                <?= $this->Html->link('👁️', ['controller' => 'Trips', 'action' => 'view', $trip->id]) ?>
                                <?php if(!empty($currentUser) && $currentUser->username === $user->username): ?>
                                    <?= $this->Html->link('✏️', ['controller' => 'Trips', 'action' => 'edit', $trip->id]) ?>
                                    <?= $this->Form->postLink('🗑️', ['controller' => 'Trips', 'action' => 'delete', $trip->id], ['confirm' => __('Are you sure?')]) ?>
                                <?php endif ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else : ?>
                <p><?= __('Cet utilisateur n\'a encore enregistré aucun voyage.') ?></p>
            <?php endif; ?>
        </div>
</div>
