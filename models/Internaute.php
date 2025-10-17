<?php

namespace app\models;

use yii\db\ActiveRecord;

class Internaute extends ActiveRecord implements \yii\web\IdentityInterface
{
    public static function tableName()
    {
        return 'fredouil.internaute';
    }

    public $password_repeat;

    public function rules()
    {
        return [
            [['pseudo', 'mail', 'pass','nom','prenom'], 'required'],
            ['mail', 'email'],
            ['photo', 'string'],
            ['pass', 'string'],
            ['permis', 'number', 'integerOnly' => true], 
            ['password_repeat', 'compare', 'compareAttribute' => 'pass'],
        ];
    }

    public function getId()
    {
        return $this->id;
    }


    // Relier les voyages et les réservations
    public function getVoyages()
    {
        return $this->hasMany(Voyage::class, ['conducteur' => 'id']);
    }

    public function getReservations()
    {
        return $this->hasMany(Reservation::class, ['voyageur' => 'id']);
    }

    public static function getUserByIdentifiant($pseudo)
    {
        return self::find()
            ->where(['pseudo' => $pseudo])
            ->one(); // On suppose qu'un pseudo est unique
    }


    public static function findIdentity($id)
    {
        return self::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    public function getAuthKey()
    {
        return ''; 
    }

    public function validateAuthKey($authKey)
    {
        return true; 
    }
    public function getUsername()
    {
        return $this->pseudo;
    }





    public static function existsByEmailOrPseudo($mail, $pseudo)
    {
        return self::find()
            ->where(['mail' => $mail])
            ->orWhere(['pseudo' => $pseudo])
            ->exists();

    }


    
}
