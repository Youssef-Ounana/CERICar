<?php

namespace app\controllers;

use app\models\SearchForm;
use Yii;
use yii\web\Controller;
use app\models\Voyage;
use app\models\Reservation;
use app\models\Trajet;



class VoyageController extends Controller
{

    public function actionSearch()
    {
        $model = new SearchForm();

        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate()) {
                // Recherche avec correspondances
                //ucfirst(strtolower($model->depart$))
                $dep=ucfirst(strtolower($model->depart));
                $arr=ucfirst(strtolower($model->arrivee));
                if ($model->acceptCorrespondance) {
                    $result = Voyage::searchVoyagesWithCorrespondances($dep,$arr, $model->nbVoyageurs);
                    $direct = $result['direct'];
                    $correspondances = $result['correspondances'];

                    // Vérification des résultats pour les voyages directs et avec correspondance
                    if (empty($direct) && empty($correspondances)) {
                        return $this->asJson([
                            'status' => 'info',
                            'resultType' => 'none',
                            'message' => 'Aucun voyage trouvé pour les critères donnés.',
                            'html' => [
                                'direct' => '',
                                'correspondance' => '',
                            ],
                        ]);
                        
                    }

                    if (empty($direct)) {
                        return $this->asJson([
                            'status' => 'success',
                            'resultType' => 'none',
                            'message' => 'Aucun voyage direct trouvé pour les critères donnés.',
                            'html' => [
                                'direct' => '',
                                'correspondance' => $this->renderPartial('_voyages_correspondances', ['correspondances' => $correspondances]),
                            ],
                        ]);
                        
                    }

                    if (empty($correspondances)) {
                        return $this->asJson([
                            'status' => 'success',
                            'resultType' => 'direct',
                            'message' => 'Aucune correspondances trouvé',
                            'html' => [
                                'direct' => $this->renderPartial('_voyages', ['voyages' => $direct, 'model' => $model,]),
                                'correspondance' => '', // Pas de correspondances
                            ],
                        ]);
                        
                    }

                    // Si des résultats ont été trouvés
                    return $this->asJson([
                        'status' => 'success',
                        'resultType' => 'deux',
                        'message' => 'Recherche terminée.',
                        'html' => [
                            'direct' => $this->renderPartial('_voyages', ['voyages' => $direct ,'model' => $model,]),
                            'correspondance' => $this->renderPartial('_voyages_correspondances', ['correspondances' => $correspondances , 'model' => $model,]),
                        ],
                    ]);
                    
                }

                // Recherche sans correspondance
                else {
                    $voyages = Voyage::searchVoyages($dep, $arr, $model->nbVoyageurs);

                    if (!empty($voyages)) {
                        return $this->asJson([
                            'status' => 'success',
                            'resultType' => 'direct',
                            'message' => 'Voyages directs trouvés.',
                            'html' => [
                                'direct' => $this->renderPartial('_voyages', ['voyages' => $voyages, 'model' => $model, ]),
                                'correspondance' => '', // Pas de correspondances
                            ],
                        ]);
                        
                    }

                    elseif (empty($voyages)){
                        return $this->asJson([
                            'status' => 'info',
                            'message' => 'Aucun voyage trouvé pour les critères donnés.',
                            'html' => '',
                        ]);
                    }

                }
            }

            return $this->asJson([
                'status' => 'error',
                'message' => 'Données invalides.',
                'errors' => $model->errors,
            ]);
        }

        return $this->render('search', [
            'model' => $model,
        ]);
    }


    public function actionReserver()
{
    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

    // Vérifier si c'est une requête AJAX
    if (!Yii::$app->request->isAjax) {
        return [
            'status' => 'error',
            'message' => 'Cette action doit être appelée via une requête AJAX.',
        ];
    }

    // Récupérer l'ID depuis POST
    $id = Yii::$app->request->post('id');
    if (!$id) {
        return [
            'status' => 'error',
            'message' => 'ID du voyage manquant.',
        ];
    }

    $voyage = Voyage::findOne($id);
    if (!$voyage) {
        return [
            'status' => 'error',
            'message' => 'Voyage introuvable.',
        ];
    }

    $nbVoyageurs = Yii::$app->request->post('nbVoyageurs', 1);

    $reservation = new Reservation();
    $reservation->voyage = $voyage->id;
    $reservation->voyageur = Yii::$app->user->id;
    $reservation->nbplaceresa = $nbVoyageurs;

    if ($reservation->save()) {
        return [
            'status' => 'success',
            'message' => 'Réservation effectuée avec succès.',
        ];
    }

    return [
        'status' => 'error',
        'message' => 'Une erreur est survenue lors de la réservation.',
    ];
}


public function actionProposer()
{
    if (Yii::$app->request->isAjax) {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $model = new Voyage();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            // Vérifier si le trajet existe
            $trajet = Trajet::findOne(['depart' => $model->depart, 'arrivee' => $model->arrivee]);

            if (!$trajet) {
                // Si le trajet n'existe pas, retourner un message d'erreur clair
                return [
                    'status' => 'error',
                    'message' => 'Le trajet spécifié n\'existe pas et ne peut pas être créé. Veuillez vérifier les informations saisies ou contacter un administrateur.',
                ];
            }

            // Associer le trajet et l'utilisateur au voyage
            $model->trajet = $trajet->id;
            $model->conducteur = Yii::$app->user->id;

            // Sauvegarder le voyage
            if ($model->save()) {
                return [
                    'status' => 'success',
                    'message' => 'Voyage proposé avec succès.',
                ];
            }

            // En cas d'erreur lors de la sauvegarde du voyage
            return [
                'status' => 'error',
                'message' => 'Une erreur est survenue lors de la sauvegarde du voyage.',
                'errors' => $model->errors,
            ];
        }

        // Retourner une erreur si les données du formulaire sont invalides
        return [
            'status' => 'error',
            'message' => 'Les données saisies sont invalides.',
            'errors' => $model->errors,
        ];
    }

    // Si ce n'est pas une requête AJAX, afficher la vue
    $model = new Voyage();
    return $this->render('proposer', ['model' => $model]);
}








}