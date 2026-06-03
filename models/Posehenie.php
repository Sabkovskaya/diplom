<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Posehenie extends ActiveRecord
{
    public static function tableName()
    {
        return 'posehenie';
    }

    public function rules()
    {
        return [
            [['user_id', 'teacher_id', 'raspisanie_id', 'data_poseheniya'], 'required'],
            [['user_id', 'teacher_id', 'raspisanie_id'], 'integer'],
            [['data_poseheniya'], 'safe'],
        ];
    }

    public function getRaspisanie()
    {
        return $this->hasOne(Raspisanie::class, ['id' => 'raspisanie_id']);
    }

    public function getTeacher()
    {
        return $this->hasOne(Teacher::class, ['id' => 'teacher_id']);
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
public function afterSave($insert, $changedAttributes)
{
    parent::afterSave($insert, $changedAttributes);

    // списываем ТОЛЬКО при создании нового посещения
    if ($insert) {

        $abonement = \app\models\KuplenieAbonementi::find()
            ->where(['user_id' => $this->user_id])
            ->andWhere(['>', 'ostatok', 0])
            ->orderBy(['id' => SORT_DESC])
            ->one();

        if ($abonement) {
            $abonement->ostatok = (int)$abonement->ostatok - 1;
            $abonement->save(false);
        }
    }
}

}


