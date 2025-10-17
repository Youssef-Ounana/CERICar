<?php

namespace app\models;

use yii\db\ActiveRecord;

class Voyage extends ActiveRecord
{

     public $depart;
     public $arrivee;
     public $distance;

    public static function tableName()
    {
        return 'fredouil.voyage';
    }

    // Relation avec Trajet
    public function getLetrajet()
    {
        return $this->hasOne(Trajet::class, ['id' => 'trajet']);
    }


    public function rules()
    {
        return [
            [['depart', 'arrivee', 'heuredepart', 'nbplacedispo', 'tarif', 'nbbagage', 'typevehicule', 'marque'], 'required'],
            [['heuredepart'], 'integer', 'min'=>0, 'max'=>23],
            [['nbplacedispo', 'nbbagage'], 'integer', 'min' => 0],
            [['tarif'], 'number', 'min' => 0],
            [['depart', 'arrivee', 'typevehicule', 'marque'], 'string', 'max' => 255],
            [['contraintes'], 'string', 'max' => 500],
        ];
    }
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'trajet' => 'Trajet',
            'heuredepart' => 'Heure de départ',
            'nbplacedispo' => 'Nombre de places disponibles',
            'tarif' => 'Tarif',
            'nbbagage' => 'Nombre de bagages',
            'typevehicule' => 'Type de véhicule',
            'marque' => 'Marque',
            'contraintes' => 'Contraintes',
            'conducteur' => 'Conducteur',
        ];
    }


    // Relation avec Reservation
    public function getLesreservations()
    {
        return $this->hasMany(Reservation::class, ['voyage' => 'id']);
    }

    public function getLeconducteur(){
        return $this->hasOne(Internaute::class, ['id' => 'conducteur']);
    }

    // Fonction pour récupérer tous les voyages associés à un trajet
    public static function getVoyagesByTrajet($trajet)
    {
        return self::find()
            ->where(['trajet' => $trajet->id])
            ->all();
    }

    public function getHeureArrivee()
    {
        $heureDepart = $this->heuredepart;  // L'heure de départ (en minutes depuis minuit)
        $duree = $this->letrajet->duree;  // La durée en minutes

        // Ajouter la durée à l'heure de départ en minutes
        $heurearrivee = $heureDepart + floor($duree / 60);  // Nous arrondissons la durée en heures entières

        return $heurearrivee;  // Retourner l'heure d'arrivée en heures entières (sans les minutes)
    }





    // Méthode de recherche
    public static function searchVoyages($depart, $arrivee, $nbVoyageurs)
    {
        return self::find()
            ->joinWith('letrajet')
            ->where(['trajet.depart' => $depart, 'trajet.arrivee' => $arrivee])
            ->andWhere(['>=', 'nbplacedispo', $nbVoyageurs])
            ->all();
    }


    public static function searchVoyagesWithCorrespondances($depart, $arrivee, $nbVoyageurs) {
        // Recherche des voyages directs
        $directVoyages = self::searchVoyages($depart, $arrivee, $nbVoyageurs);
    
        // Recherche des voyages potentiels de départ (premier trajet)
        $potentialStarts = self::find()->joinWith('letrajet')
            ->where(['trajet.depart' => $depart])
            ->andWhere(['>=', 'nbplacedispo', $nbVoyageurs])
            ->all();
    
        $results = [];
        foreach ($potentialStarts as $startVoyage) {
            // Calcul de l'heure d'arrivée et la destination du premier voyage
            $heureArriveeStart = $startVoyage->heurearrivee;
            $destinationStart = $startVoyage->letrajet->arrivee;
    
            // Recherche des voyages suivants (second trajet) après l'heure d'arrivée du premier
            $nextVoyages = self::find()->joinWith('letrajet')
                ->where(['trajet.depart' => $destinationStart]) // Doit correspondre à la destination du premier voyage
                ->andWhere(['trajet.arrivee' => $arrivee]) // Doit arriver à la destination finale
                ->andWhere(['>=', 'nbplacedispo', $nbVoyageurs])
                ->andWhere(['>', 'heuredepart', $heureArriveeStart]) // Départ après l'arrivée du premier voyage
                ->all();
    
            foreach ($nextVoyages as $nextVoyage) {
                // Calcul du coût total des correspondances
                $results[] = [
                    'first' => $startVoyage,
                    'second' => $nextVoyage,
                    'totalCost' => $startVoyage->tarif + $nextVoyage->tarif,
                ];
            }
        }
    
        // Retourner les voyages directs et les voyages avec correspondances
        return ['direct' => $directVoyages, 'correspondances' => $results];
    }
    
    


}
