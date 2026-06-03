<?php

namespace app\models;

use Yii;
use app\models\Teacher;
use app\models\Napravleniya;
use app\models\Zapis;
/**
 * This is the model class for table "raspisanie".
 *
 * @property int $id
 * @property int $teacher_id
 * @property int $napravlenie_id
 * @property string $data
 * @property string $nahalo
 * @property string $konec
 * @property int $mest
 */
class Raspisanie extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'raspisanie';
    }
public function getTeacher()
{
    return $this->hasOne(Teacher::class, ['id' => 'teacher_id']);
}

public function getNapravleniya()
{
    return $this->hasOne(Napravleniya::class, ['id' => 'napravlenie_id']);
}
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['teacher_id', 'napravlenie_id', 'data', 'nahalo', 'konec', 'mest'], 'required'],
            [['teacher_id', 'napravlenie_id', 'mest'], 'integer'],
            [['data', 'nahalo', 'konec'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'teacher_id' => 'Teacher ID',
            'napravlenie_id' => 'Napravleniya ID',
            'data' => 'Data',
            'nahalo' => 'Nahalo',
            'konec' => 'Konec',
            'mest' => 'Mest',
        ];
    }
public function getZapisi()
{
    return $this->hasMany(Zapis::class, ['raspisanie_id' => 'id']);
}

}
    
            