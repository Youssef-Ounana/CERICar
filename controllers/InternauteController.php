<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Internaute;
use app\models\Voyage;
use app\models\Reservation;
use app\models\Trajet;

class InternauteController extends Controller
{

    public function actionIndex($pseudo = null)
    {
        $query = Internaute::find();
        $internautes = $query->orderBy('id')->all();
        return $this->render('index', [
            'internautes' => $internautes,
        ]);
    }

    public function actionView($pseudo)
    {
        // Récupérer l'internaute par pseudo
        $internaute = Internaute::getUserByIdentifiant($pseudo);


        $voyages=$internaute->voyages;


        $reservations = $internaute->reservations;

        return $this->render('view', [
            'internaute' => $internaute,
            'voyages' => $voyages,
            'reservations' => $reservations,
        ]);
    }
}



