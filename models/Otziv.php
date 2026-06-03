<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "otziv".
 *
 * @property int $id
 * @property int $user_id
 * @property int $teacher_id
 * @property int $reyting
 * @property string $comment
 * @property string $status
 */
class Otziv extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const STATUS_NA_RASSMOTRENII = 'На рассмотрении';
    const STATUS_OTKLONEN = 'Отклонен';
    const STATUS_OPUBLIKOVAN = 'Опубликован';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'otziv';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'teacher_id', 'reyting', 'comment', 'status'], 'required'],
            [['user_id', 'teacher_id', 'reyting'], 'integer'],
            [['comment', 'status'], 'string'],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
        ];
    }

    /**
     * {@inheritdoc}
     */
   public function attributeLabels()
{
    return [
        'reyting' => 'Оценка',
        'comment' => 'Ваш отзыв',
    ];
}


    /**
     * column status ENUM value labels
     * @return string[]
     */
    public static function optsStatus()
    {
        return [
            self::STATUS_NA_RASSMOTRENII => 'На рассмотрении',
            self::STATUS_OTKLONEN => 'Отклонен',
            self::STATUS_OPUBLIKOVAN => 'Опубликован',
        ];
    }

    /**
     * @return string
     */
    public function displayStatus()
    {
        return self::optsStatus()[$this->status];
    }

    /**
     * @return bool
     */
    public function isStatusNaRassmotrenii()
    {
        return $this->status === self::STATUS_NA_RASSMOTRENII;
    }

    public function setStatusToNaRassmotrenii()
    {
        $this->status = self::STATUS_NA_RASSMOTRENII;
    }

    /**
     * @return bool
     */
    public function isStatusOtklonen()
    {
        return $this->status === self::STATUS_OTKLONEN;
    }

    public function setStatusToOtklonen()
    {
        $this->status = self::STATUS_OTKLONEN;
    }

    /**
     * @return bool
     */
    public function isStatusOpublikovan()
    {
        return $this->status === self::STATUS_OPUBLIKOVAN;
    }

    public function setStatusToOpublikovan()
    {
        $this->status = self::STATUS_OPUBLIKOVAN;
    }
    public function getTeacher()
{
    return $this->hasOne(Teacher::class, ['id' => 'teacher_id']);
}
}
