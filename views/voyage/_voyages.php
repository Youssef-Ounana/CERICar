<?php
use yii\helpers\Html;
?>

<div class="voyages-list">
    <h2 class="text-primary mb-4">Voyages Directs</h2>

    <?php if (!empty($voyages)): ?>
        <div class="row">
            <?php foreach ($voyages as $voyage): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-header text-center bg-dark text-white">
                            <h5 class="card-title">Départ: <?= Html::encode($voyage->letrajet->depart ?? 'Non spécifié') ?></h5>
                            <h6 class="card-subtitle">Arrivée: <?= Html::encode($voyage->letrajet->arrivee ?? 'Non spécifié') ?></h6>
                        </div>
                        <div class="card-body">
                            <p><strong>Distance:</strong> <?= Html::encode(intval($voyage->letrajet->distance) ?? 'N/A') ?> km</p>
                            <p><strong>Heure de départ:</strong> <?= Html::encode($voyage->heuredepart) ?>h</p>
                            <p><strong>Heure d'arrivée:</strong> <?= Html::encode(sprintf('%02d:00', $voyage->heurearrivee % 24)) ?>h</p>
                            <p><strong>Durée:</strong> <?= Html::encode(intval($voyage->letrajet->duree / 60) ?? 'N/A') ?>h</p>
                            <p><strong>Places disponibles:</strong> <?= Html::encode($voyage->nbplacedispo ?? '0') ?></p>
                            <p><strong>Tarif:</strong> <?= Html::encode($voyage->tarif) ?>€</p>
                            <p><strong>Conducteur:</strong> <?= Html::encode($voyage->leconducteur->pseudo ?? 'Anonyme') ?></p>
                            <p><strong>Contrainte:</strong> <?= Html::encode($voyage->contraintes ?? 'Pas de Contrainte') ?></p>
                        </div>
                        <div class="card-footer text-center">
                            <button 
                                class="btn btn-primary reserver-btn" 
                                data-id="<?= $voyage->id ?>" 
                                data-voyageurs="<?= $model->nbVoyageurs ?>" 
                                data-guest="<?= Yii::$app->user->isGuest ? 'true' : 'false' ?>">
                                <i class="bi bi-cart"></i> Réserver
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-warning text-center" role="alert">
            Aucun voyage trouvé.
        </div>
    <?php endif; ?>
</div>
