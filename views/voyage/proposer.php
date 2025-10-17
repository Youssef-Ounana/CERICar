<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;

$this->title = 'Proposer un voyage';
$this->registerJsFile('@web/js/proposer.js', ['depends' => [\yii\web\JqueryAsset::class]]);

?>

<h1><?= Html::encode($this->title) ?></h1>

<div class="voyage-form">
    <?php $form = ActiveForm::begin(['id' => 'voyage-form', 'action' => ['voyage/proposer'], 'method' => 'POST']); ?>

    <!-- Champs pour le trajet -->
    <h4>Trajet</h4>
    <?= $form->field($model, 'depart')->textInput(['placeholder' => 'Ville de départ'])->label('Ville de départ') ?>
    <?= $form->field($model, 'arrivee')->textInput(['placeholder' => 'Ville d\'arrivée'])->label('Ville d\'arrivée') ?>

    <!-- Champs pour le voyage -->
    <h4>Voyage</h4>
    <?= $form->field($model, 'heuredepart')->input('number', ['min' => 0])->label('Heure de départ') ?>
    <?= $form->field($model, 'nbplacedispo')->input('number', ['min' => 1])->label('Places disponibles') ?>
    <?= $form->field($model, 'tarif')->input('number', ['step' => '0.01', 'min' => 0])->label('Tarif par voyageur') ?>
    <?= $form->field($model, 'nbbagage')->input('number', ['min' => 0])->label('Bagages par voyageur') ?>
    <?= $form->field($model, 'typevehicule')->dropDownList([
        'Citadine' => 'Citadine',
        'Berline compacte' => 'Berline compacte',
        'Break' => 'Break',
        'Routière' => 'Routière',
        'Monospace' => 'Monospace',
        'SUV' => 'SUV',
    ], ['prompt' => 'Sélectionnez un type de véhicule'])->label('Type de véhicule') ?>
    <?= $form->field($model, 'marque')->textInput()->label('Marque') ?>
    <?= $form->field($model, 'contraintes')->textarea(['rows' => 4])->label('Contraintes') ?>

    <div class="form-group">
        <?= Html::submitButton('Proposer', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
