<?php

namespace app\controllers;

use app\models\Internaute;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
{
    // Si l'utilisateur est déjà connecté, rediriger vers la page d'accueil
    if (!Yii::$app->user->isGuest) {
        return $this->goHome();
    }

    $model = new LoginForm();

    // Vérifier si c'est une requête AJAX
    if (Yii::$app->request->isAjax) {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            // Tenter la connexion
            if ($model->login()) {
                $redirectUrl = Yii::$app->request->get('redirect', Yii::$app->homeUrl);
                return $this->redirect($redirectUrl);
            }

            return [
                'status' => 'error',
                'message' => 'Identifiants incorrects. Veuillez réessayer.',
            ];
        }

        return [
            'status' => 'error',
            'message' => 'Les données saisies sont invalides.',
            'errors' => $model->errors,
        ];
    }

    // Si ce n'est pas une requête AJAX, gérer la connexion classique
    if ($model->load(Yii::$app->request->post()) && $model->login()) {
         $redirectUrl = Yii::$app->request->get('redirect', Yii::$app->homeUrl);
        return $this->redirect($redirectUrl);
    }

    // Réinitialiser le champ de mot de passe pour éviter de le conserver dans la vue
    $model->password = '';

    return $this->render('login', [
        'model' => $model,
    ]);
}


    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
        return $this->render('about');
    }

    public function actionRegister()
    {
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
    
            $model = new Internaute();
    
            if ($model->load(Yii::$app->request->post()) && $model->validate()) {
    
                // Vérifier si l'utilisateur existe déjà
                if (Internaute::existsByEmailOrPseudo($model->mail, $model->pseudo)) {
                    return [
                        'status' => 'error',
                        'message' => 'Un utilisateur avec cet email ou pseudo existe déjà.',
                    ];
                }
    
                // Créer un nouvel utilisateur
                $user = new Internaute();
                $user->pseudo = $model->pseudo;
                $user->nom = $model->nom;
                $user->prenom = $model->prenom;
                $user->photo = $model->photo ?: 'https://www.europe-escapade.com/img/articles/13baf0dc6fd2e29bc5a46162403ee6812bbacf01.jpeg'; // Assigner la photo par défaut si vide
                $user->permis = $model->permis;
                $user->mail = $model->mail;
                //$user->pass = $model->pass;
                $user->pass = sha1($model->pass);
                //$user->pass = password_hash($model->pass, PASSWORD_DEFAULT);                

                
    
                if ($user->save()) {
                    return $this->redirect(['site/login']);
                }
    
                return [
                    'status' => 'error',
                    'message' => 'Une erreur est survenue lors de l’inscription. Veuillez réessayer.',
                ];
            }
    
            return [
                'status' => 'error',
                'message' => 'Les données saisies sont invalides. Veuillez vérifier vos informations.',
                'errors' => $model->errors,
            ];
        }
    
        // Si ce n'est pas une requête AJAX, afficher la vue d'inscription
        $model = new Internaute();
        return $this->render('register', ['model' => $model]);
    }
    
}
