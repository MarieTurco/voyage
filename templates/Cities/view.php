<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\City $city
 */
?>
<div class="row">
    <div class="column column-80">
        <div class="cities view content">
            <h3><?= h($city->name) ?></h3>
            <table>
                <tr>
                    <th><?= __('Pays') ?></th>
                    <td><?= h($city->country) ?></td>
                </tr>
                <tr>
                    <th><?= __('Date d\'ajout') ?></th>
                    <td><?= h($city->created->i18nFormat('EEEE d MMMM yyyy à HH:mm', 'Europe/Paris', 'fr_FR')) ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Voyages Associés') ?></h4>
                <?php if (!empty($city->trips)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('#') ?></th>
                            <th><?= __('Utilisateur') ?></th>
                            <th><?= __('Titre') ?></th>
                            <th><?= __('Date de création') ?></th>
                        </tr>
                        <?php foreach ($city->trips as $trip) : ?>
                        <tr>
                            <td><?= h($trip->id) ?></td>
                            <td><?= $this->Html->link($trip->user->username, ['controller' => 'Users', 'action' => 'view', $trip->user->id]) ?></td>
                            <td><?= h($trip->title) ?></td>
                            <td><?= h($trip->created) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
