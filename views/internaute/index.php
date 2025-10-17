<?php
/** @var $internaute app\models\Internaute */
use yii\helpers\Html;

?>

<h1>Internautes</h1>
<ul>
    <?php foreach ($internautes as $internaute): ?>
        <li>
            <?= Html::encode("{$internaute->nom} {$internaute->prenom}") ?> -
            <?= Html::encode($internaute->pseudo) ?>
            <!-- Lien vers la page de détails de l'internaute -->
            <?= Html::a('Voir détails', ['internaute/view', 'pseudo' => $internaute->pseudo]) ?>
        </li>
    <?php endforeach; ?>
</ul>



