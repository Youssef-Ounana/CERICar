<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;

$this->title = 'Connexion';
$this->registerJsFile('@web/js/login.js', ['depends' => [\yii\web\JqueryAsset::class]]);

?>

<h1><?= Html::encode($this->title) ?></h1>


<?php $form = ActiveForm::begin(['id' => 'login-form','action' => ['site/login'],'method' => 'POST',]); ?>

    <?= $form->field($model, 'email') ?>
    <?= $form->field($model, 'password')->passwordInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Se connecter', ['class' => 'btn btn-primary']) ?>
    </div>
    <p>Vous n'avez pas de compte ? <a href="<?= Yii::$app->urlManager->createUrl(['site/register']) ?>" class="text-body-secondary"> Créer un</a> </p> 

<?php ActiveForm::end(); ?>
