<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;

/** @var $model app\models\Internaute */


$this->title = 'Register';
$this->registerJsFile('@web/js/register.js', ['depends' => [\yii\web\JqueryAsset::class]]);

?>

<h1><?= Html::encode($this->title) ?></h1>


<?php $form = ActiveForm::begin(['id' => 'register-form','action' => ['site/register'],'method' => 'POST',]); ?>

<?= $form->field($model, 'pseudo') ?>
<div class="row">
    <div class="col">
        <?= $form->field($model, 'nom') ?>
    </div>
    <div class="col">
        <?= $form->field($model, 'prenom') ?>

    </div>
</div>
<?= $form->field($model, 'photo') ?>
<?= $form->field($model, 'permis')->input('number', ['min' => 0]) ?>
<?= $form->field($model, 'mail') ?>
<?= $form->field($model, 'pass')->passwordInput() ?>
<?= $form->field($model, 'password_repeat')->passwordInput() ?>


<div class="form-group">
    <?= Html::submitButton('S\'inscrire', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>
