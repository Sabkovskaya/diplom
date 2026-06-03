<?php

namespace app\models;

use yii\db\ActiveRecord;

class Teacher extends ActiveRecord
{
    public static function tableName()
    {
        return 'teacher';
    }

    public function rules()
    {
        return [
            [['user_id'], 'integer'],
            [['staz'], 'number'],
            [['reiting'], 'number'],
            [['opisanie', 'obrazovanie'], 'string'], 
        ];
    }

    public function attributeLabels()
    {
        return [
            'user_id' => 'Пользователь',
            'opisanie' => 'Описание',
            'obrazovanie' => 'Образование',
            'staz' => 'Стаж',
            'reiting' => 'Рейтинг',
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}