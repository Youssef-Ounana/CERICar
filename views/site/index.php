<?php

/** @var yii\web\View $this */

$this->title = 'My Yii Application';
?>
<div class="site-index d-flex flex-column h-100">

    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
        <h1 class="display-4" style="color: #F6FCDF;"> <strong>Bienvenue dans CERICar! </strong> </h1>
        <h4 class="display-4" style="color: #F6FCDF;">Application de covoiturage!</h4>

        <br>

        <p>
            <?php
            use yii\helpers\Html;

            // Add this link to navigate to the search page
            echo Html::a('Go to Search Page', ['voyage/search'], ['class' => 'btn btn-lg btn-success']);
            ?>
        </p>

    </div>
</div>
