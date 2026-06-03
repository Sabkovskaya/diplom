<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Abonement extends ActiveRecord
{
    public static function tableName()
    {
        return 'abonement';
    }

    public function rules()
    {
        return [
            [['nazvanie', 'opisanie', 'price', 'srok'], 'required'],
            [['opisanie'], 'string'],
            [['price'], 'number'],
            [['kov_vo_zatytiy', 'srok'], 'integer'],
            [['nazvanie'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nazvanie' => 'Название',
            'opisanie' => 'Описание',
            'price' => 'Цена',
            'kov_vo_zatytiy' => 'Количество занятий',
            'srok' => 'Срок (дней)',
        ];
    }

    public function getKuplenie()
    {
        return $this->hasMany(KuplenieAbonementi::class, ['abonement_id' => 'id']);
    }
}



