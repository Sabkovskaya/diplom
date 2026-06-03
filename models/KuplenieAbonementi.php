<?php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class KuplenieAbonementi extends ActiveRecord
{
    public static function tableName()
    {
        return 'kuplenie_abonementi';
    }

    public function rules()
    {
        return [
            [['user_id', 'abonement_id', 'data_pokupki'], 'required'],
            [['user_id', 'abonement_id', 'ostatok'], 'integer'],
            [['data_pokupki'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'user_id' => 'Пользователь',
            'abonement_id' => 'Абонемент',
            'data_pokupki' => 'Дата покупки',
            'ostatok' => 'Остаток',
        ];
    }

    public function getAbonement()
    {
        return $this->hasOne(Abonement::class, ['id' => 'abonement_id']);
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}


