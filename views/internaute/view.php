<?php
use yii\helpers\Html;

/** @var $internaute app\models\Internaute */
/** @var $voyages app\models\Voyage[] */
/** @var $reservations app\models\Reservation[] */
?>

<div class="profile-container">
    <h1 class="text-primary">Profil de l'Internaute</h1>
    <hr>

    <h2 class="text-secondary">Informations personnelles</h2>
    <div class="row mb-4">
        <div class="col-md-4">
            <img src="<?= Html::encode($internaute->photo) ?>" alt="Photo de profil" class="img-thumbnail" style="max-width: 150px;">
        </div>
        <div class="col-md-8">
            <p><strong>Pseudo :</strong> <?= Html::encode($internaute->pseudo) ?></p>
            <p><strong>Nom :</strong> <?= Html::encode($internaute->nom) ?> <?= Html::encode($internaute->prenom) ?></p>
            <p><strong>Email :</strong> <?= Html::encode($internaute->mail) ?></p>
            <p><strong>Permis :</strong> <?= $internaute->permis ? Html::encode($internaute->permis) : 'Pas de permis' ?></p>
        </div>
    </div>

    <h2 class="text-secondary">Propositions de voyage</h2>
    <?php if (!empty($voyages)): ?>
        <div class="row">
            <?php foreach ($voyages as $voyage): ?>
                <div class="col-12 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-dark text-white">
                            <h5 class="card-title">Trajet: <?= Html::encode($voyage->letrajet->depart) ?> → <?= Html::encode($voyage->letrajet->arrivee) ?></h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Distance:</strong> <?= Html::encode($voyage->letrajet->distance) ?> km</p>
                            <p><strong>Conducteur:</strong> <?= Html::encode($voyage->leconducteur->pseudo) ?></p>
                            <p><strong>Type de véhicule:</strong> <?= Html::encode($voyage->typevehicule) ?></p>
                            <p><strong>Tarif:</strong> <?= Html::encode($voyage->tarif) ?>€</p>
                            <p><strong>Places disponibles:</strong> <?= Html::encode($voyage->nbplacedispo) ?></p>
                            <p><strong>Contrainte:</strong> <?= Html::encode($voyage->contraintes) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="text-muted">Aucune proposition de voyage.</p>
    <?php endif; ?>

    <h2 class="text-secondary">Réservations</h2>
    <?php if (!empty($reservations)): ?>
        <div class="row">
            <?php foreach ($reservations as $reservation): ?>
                <div class="col-12 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-dark text-white">
                            <h5 class="card-title">Trajet: <?= Html::encode($reservation->levoyage->letrajet->depart) ?> → <?= Html::encode($reservation->levoyage->letrajet->arrivee) ?></h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Places réservées:</strong> <?= Html::encode($reservation->nbplaceresa) ?></p>
                            <p><strong>Voyageur:</strong> <?= Html::encode($reservation->linternaute->pseudo) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="text-muted">Aucune réservation.</p>
    <?php endif; ?>
</div>
