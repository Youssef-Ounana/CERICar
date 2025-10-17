<?php
use yii\helpers\Html;
?>

<div class="correspondances-list">
    <h3>correspondance</h3>
    <?php if (!empty($correspondances)): ?>
        <div class="row row-cols-1 row-cols-md-3 g-4"> 
            <?php foreach ($correspondances as $correspondance): ?>
                <div class="col">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title card-header">Voyage avec correspondance</h5>
                            
                            <!-- Premier voyage (correspondance) -->
                            <p class="card-text"><strong>Premier voyage:</strong></p>
                            <p class="card-text">Départ: <?= Html::encode($correspondance['first']->letrajet->depart) ?> </p>
                            <p class="card-text">Arrivée: <?= Html::encode($correspondance['first']->letrajet->arrivee) ?> </p>
                            <p class="card-text">Nb Places: <?= Html::encode($correspondance['first']->nbplacedispo) ?> </p>
                            <p class="card-text">heure: <?= Html::encode($correspondance['first']->heuredepart) ?>h </p>
                            <p class="card-text">heure arr: <?= Html::encode($correspondance['first']->heurearrivee) ?>h </p>
                            <p class="card-text">duree: <?= Html::encode(intval($correspondance['first']->letrajet->duree/60) ) ?>h </p>
                            <p class="card-text">Tarif: <?= Html::encode($correspondance['first']->tarif) ?>€ </p>

                            <hr>

                            <!-- Deuxième voyage (correspondance) -->
                            <p class="card-text"><strong>Deuxième voyage:</strong></p>
                            <p class="card-text">Départ: <?= Html::encode($correspondance['second']->letrajet->depart) ?> </p>
                            <p class="card-text">Arrivée: <?= Html::encode($correspondance['second']->letrajet->arrivee) ?> </p>
                            <p class="card-text">Nb Places: <?= Html::encode($correspondance['second']->nbplacedispo) ?> </p>
                            <p class="card-text">heure: <?= Html::encode($correspondance['second']->heuredepart) ?>h </p>
                            <p class="card-text">heure arr: <?= Html::encode($correspondance['second']->heurearrivee) ?>h </p>
                            <p class="card-text">duree: <?= Html::encode(intval($correspondance['second']->letrajet->duree/60) ) ?>h </p>
                            <p class="card-text">Tarif: <?= Html::encode($correspondance['second']->tarif) ?>€ </p>

                            <hr>

                            <!-- Détails de la correspondance -->
                            <p class="card-text"><strong>Coût total des voyages:</strong> <?= Html::encode($correspondance['totalCost']) ?>€</p>
                        </div>
                        <div class="card-footer">
                            <small class="text-body-secondary">Proposé par: <?= Html::encode($correspondance['first']->leconducteur->pseudo) ?> et <?= Html::encode($correspondance['second']->leconducteur->pseudo) ?></small>
                            <button class="btn btn-outline-primary me-2 reserver-btn" >
                                Réserver
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>Aucune correspondance trouvée.</p>
    <?php endif; ?>
</div>
