<?php
/**
 * @var $internaute app\models\Internaute
 * @var $voyagesProposes app\models\Voyage[]
 * @var $reservations app\models\Reservation[]
 */
?>

<div class="container py-5">
    <!-- Profil Section -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h1 class="card-title">Profil de <?= Html::encode($internaute->pseudo) ?></h1>
        </div>
        <div class="card-body">
            <p><strong>Nom :</strong> <?= Html::encode($internaute->nom) ?></p>
            <p><strong>Prénom :</strong> <?= Html::encode($internaute->prenom) ?></p>
        </div>
    </div>

    <!-- Voyages Proposés Section -->
    <div class="card mb-4">
        <div class="card-header bg-secondary text-white">
            <h2 class="card-title mb-0">Voyages proposés</h2>
        </div>
        <div class="card-body">
            <?php if ($voyagesProposes): ?>
                <ul class="list-group">
                    <?php foreach ($voyagesProposes as $voyage): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?= Html::encode($voyage->trajet->depart) ?> - <?= Html::encode($voyage->trajet->arrivee) ?>
                            <span class="badge bg-primary"><?= Html::encode($voyage->trajet->distance) ?> km</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="text-muted">Aucun voyage proposé.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Réservations Section -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h2 class="card-title mb-0">Réservations</h2>
        </div>
        <div class="card-body">
            <?php if ($reservations): ?>
                <ul class="list-group">
                    <?php foreach ($reservations as $reservation): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Voyage : <?= Html::encode($reservation->voyage->trajet->depart) ?> - <?= Html::encode($reservation->voyage->trajet->arrivee) ?>
                            <span class="badge bg-secondary">Réservé</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="text-muted">Aucune réservation.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
