<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "akcii".
 *
 * @property int $id
 * @property string $nazvanie
 * @property string $opisanie
 * @property string $image
 */
class Akcii extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'akcii';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nazvanie', 'opisanie', 'image'], 'required'],
            [['opisanie', 'image'], 'string'],
            [['nazvanie'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nazvanie' => 'Nazvanie',
            'opisanie' => 'Opisanie',
            'image' => 'Image',
        ];
    }

}
