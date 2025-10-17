<?php

/** @var $model app\models\SearchForm */
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Rechercher un voyage';
$this->registerJsFile('@web/js/search.js', ['depends' => [\yii\web\JqueryAsset::class]]);
$this->registerJsFile('@web/js/reserver.js', ['depends' => [\yii\web\JqueryAsset::class]]);


?>

<script>
    var reserverUrl = '<?= Yii::$app->urlManager->createUrl(["voyage/reserver"]) ?>';
</script>

<h1><?= Html::encode($this->title) ?></h1>



<div class="voyage-search">
    <?php $form = ActiveForm::begin([
        'id' => 'voyage-search-form',
        'action' => ['voyage/search'],
        'method' => 'POST',
    ]); ?>

    <?= $form->field($model, 'depart')->textInput(['placeholder' => 'Ville de départ'])->label('Ville de départ') ?>
    <?= $form->field($model, 'arrivee')->textInput(['placeholder' => 'Ville d\'arrivée'])->label('Ville d\'arrivée') ?>
    <?= $form->field($model, 'nbVoyageurs')->input('number', ['min' => 1])->label('Nombre de voyageurs') ?>
    <?= $form->field($model, 'acceptCorrespondance')->checkbox()->label('') ?>


    <?= Html::submitButton('Rechercher', ['class' => 'btn btn-primary']) ?>

    <?php ActiveForm::end(); ?>
</div>

<div id="direct"></div>
<div id="correspondance"></div>


