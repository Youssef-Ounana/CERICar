<?php

namespace app\models;

use yii\db\ActiveRecord;

class Reservation extends ActiveRecord
{
    public static function tableName()
    {
        return 'fredouil.reservation';
    }


    public function rules()
    {
        return [
            [['voyage', 'voyageur', 'nbplaceresa'], 'required'], // Attributs obligatoires
            [['voyage', 'voyageur', 'nbplaceresa'], 'integer'], // Doit être des entiers
            [['nbplaceresa'], 'integer', 'min' => 1], // Minimum de 1 place
        ];
    }

    public function getLevoyage()
    {
        return $this->hasOne(Voyage::class, ['id' => 'voyage']);
    }

    public function getLinternaute()
    {
        return $this->hasOne(Internaute::class, ['id' => 'voyageur']);
    }



    // Fonction pour récupérer toutes les réservations associées à un voyage
    public static function getReservationByVoyage($voyage)
    {
        return self::find()
            ->where(['voyage' => $voyage->id])
            ->all();
    }
}
