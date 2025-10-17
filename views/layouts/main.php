<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? '']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>

<?php
$bodyStyle = '';
if (Yii::$app->controller->id === 'site' && Yii::$app->controller->action->id === 'index') {
    $bodyStyle = "background: url('/~uapv2100334/Projet_CERICar/web/images/bg.jpg') no-repeat center center fixed; background-size: cover; ";
}
?>
<body class="d-flex flex-column h-100" style="<?= $bodyStyle ?>">

<?php $this->beginBody() ?>

<header id="header" style="background-color: #1A1A19;">
    <div class="container ">
        <header class=" d-flex flex-wrap align-items-center justify-content-center justify-content-md-between py-3 mb-4 border-bottom">
            <!-- Brand Logo -->
            <div class="col-md-3 mb-2 mb-md-0">
                <a href="<?= Yii::$app->homeUrl ?>" class="d-inline-flex link-body-emphasis text-decoration-none">
                    <svg class="bi" width="40" height="32" role="img" aria-label="Bootstrap"><use xlink:href="#bootstrap"/></svg>
                </a>
            </div>

            <!-- Navigation Links -->
            <ul class="nav col-12 col-md-auto mb-2 justify-content-center mb-md-0">
                <li><a href="<?= Yii::$app->homeUrl ?>" class="nav-link px-2 link-secondary">Home</a></li>
                <li><a href="<?= Yii::$app->urlManager->createUrl(['/site/about']) ?>" class="nav-link px-2">About</a></li>
                <li><a href="<?= Yii::$app->urlManager->createUrl(['/site/contact']) ?>" class="nav-link px-2">Contact</a></li>
                <li><a href="<?= Yii::$app->urlManager->createUrl(['/internaute/index']) ?>" class="nav-link px-2">Internaute</a></li>
                <li><a href="<?= Yii::$app->urlManager->createUrl(['/voyage/search']) ?>" class="nav-link px-2">Search</a></li>
            </ul>

            <!-- Login/Logout Buttons -->
            <div class="col-md-3 text-end">
                <?php if (Yii::$app->user->isGuest): ?>
                    <a href="<?= Yii::$app->urlManager->createUrl(['/site/login']) ?>" class="btn btn-outline-primary me-2">Se Connecter</a>
                    <a href="<?= Yii::$app->urlManager->createUrl(['/site/register']) ?>" class="btn btn-primary">S'inscrire</a>
                <?php else: ?>
                    <div class="d-flex align-items-center justify-content-between">
                        <?= Html::beginForm(['/site/logout'], 'post', ['class' => 'd-inline']) ?>
                        <?= Html::submitButton(
                            'Logout (' . Yii::$app->user->identity->username . ')',
                            ['class' => 'btn btn-primary me-2']
                        ) ?>
                        <?= Html::endForm() ?>

                        <a href="<?= Yii::$app->urlManager->createUrl(['internaute/view', 'pseudo' => Yii::$app->user->identity->username]) ?>" class="btn btn-primary me-2">Mon Compte</a>

                        <a href="<?= Yii::$app->urlManager->createUrl(['/voyage/proposer']) ?>" class="btn btn-primary">Proposer un voyage</a>
                    </div>
                <?php endif; ?>
            </div>
        </header>
    </div>
</header>




<main id="main" class="flex-shrink-0" role="main">
    <div class="container" >
        
        <div id="notification-banner" style="display: none; background-color: #f0f0f0; padding: 10px; margin-bottom: 20px;">
            <span id="notification-message"></span>
        </div>

        <?php if (!empty($this->params['breadcrumbs'])): ?>
            <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs']]) ?>
        <?php endif ?>
        <?= Alert::widget() ?>
        <?= $content ?>
    </div>


</main>

<footer id="footer" class="mt-auto py-3">
    <div class="container">
        <div class="row text-muted" >
            <div class="col-md-6 text-center text-md-start" style="color: #F6FCDF;">&copy; CERICar <?= date('Y') ?></div>
            <div class="col-md-6 text-center text-md-end" style="color: #F6FCDF;"><?= Yii::powered() ?></div>
        </div>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
