<?php

namespace app\models;

use Yii;
use yii\base\Model;


class LoginForm extends Model
{
    public $email;
    public $password;

    

    public function rules()
    {
        return [
            [['email', 'password'], 'required'],
            ['email', 'email'],
        ];
    }

    public function login()
    {
        $user = Internaute::find()->where(['mail' => $this->email])->one();


        if (!$user) {
            Yii::debug('User not found for email: ' . $this->email, __METHOD__);
            return false;
        }

        //if ($this->password !== $user->pass) {
        if (sha1($this->password) !== $user->pass) {
            Yii::debug('Password mismatch for user: ' . $this->email, __METHOD__);
            return false;
        }

        else {
            Yii::$app->user->login($user);
            return true;
        }
    }

}
