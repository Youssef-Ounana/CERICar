<?php

namespace app\models;

use yii\db\ActiveRecord;

class Trajet extends ActiveRecord
{
    public static function tableName()
    {
        return 'fredouil.trajet';
    }

    public function rules()
    {
        return [
            [['depart', 'arrivee'], 'required'], // Tous ces champs sont obligatoires
            [['depart', 'arrivee'], 'string', 'max' => 25], // Validation de longueur pour les villes
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'depart' => 'Ville de départ',
            'arrivee' => 'Ville d\'arrivée',
            'distance' => 'Distance (en km)',
        ];
    }



    // Fonction pour récupérer un trajet à partir des villes de départ et d'arrivée
    public static function getTrajet($depart, $arrivee)
    {
        return self::find()
            ->where(['depart' => $depart, 'arrivee' => $arrivee])
            ->one(); // On suppose qu'il y a un seul trajet avec ces informations
    }

    public function getDuree()
{
    return $this->distance; // Durée en minutes équivalente à la distance en kilomètres
}



}
