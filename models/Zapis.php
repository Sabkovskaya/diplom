<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "zapis".
 *
 * @property int $id
 * @property int $user_id
 * @property int $raspisanie_id
 */
class Zapis extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'zapis';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'raspisanie_id'], 'required'],
            [['user_id', 'raspisanie_id'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'raspisanie_id' => 'Raspisanie ID',
        ];
    }
public function getUser()
{
    return $this->hasOne(User::class, [
        'id' => 'user_id'
    ]);
}

public function getRaspisanie()
{
    return $this->hasOne(Raspisanie::class, [
        'id' => 'raspisanie_id'
    ]);
}
}
