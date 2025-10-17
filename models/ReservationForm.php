<?php
namespace app\models;

use yii\base\Model;

class SearchForm extends Model
{

    public $nbVoyageurs;

    public function rules()
    {
        return [
            [['pseudo', 'nbVoyageur'], 'required'],
            [['nbVoyageurs'], 'integer', 'min' => 1],
        ];
    }

}