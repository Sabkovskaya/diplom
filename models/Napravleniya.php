<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "napravleniya".
 *
 * @property int $id
 * @property string $nazvanie
 * @property string $opisanie
 * @property string $image
 * @property string $sloznost
 * @property int $dlitelnost
 * @property int $temperatura
 */
class Napravleniya extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const SLOZNOST_NACINAUSIJ = 'Начинающий';
    const SLOZNOST_SREDNIJ = 'Средний';
    const SLOZNOST_PRODVINUTYJ = 'Продвинутый';
    const SLOZNOST_OBSIJ = 'Общий';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'napravleniya';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nazvanie', 'opisanie', 'image', 'sloznost', 'dlitelnost', 'temperatura'], 'required'],
            [['opisanie', 'image', 'sloznost'], 'string'],
            [['dlitelnost', 'temperatura'], 'integer'],
            [['nazvanie'], 'string', 'max' => 255],
            ['sloznost', 'in', 'range' => array_keys(self::optsSloznost())],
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
            'sloznost' => 'Sloznost',
            'dlitelnost' => 'Dlitelnost',
            'temperatura' => 'Temperatura',
        ];
    }


    /**
     * column sloznost ENUM value labels
     * @return string[]
     */
    public static function optsSloznost()
    {
        return [
            self::SLOZNOST_NACINAUSIJ => 'Начинающий',
            self::SLOZNOST_SREDNIJ => 'Средний',
            self::SLOZNOST_PRODVINUTYJ => 'Продвинутый',
            self::SLOZNOST_OBSIJ => 'Общий',
        ];
    }

    /**
     * @return string
     */
    public function displaySloznost()
    {
        return self::optsSloznost()[$this->sloznost];
    }

    /**
     * @return bool
     */
    public function isSloznostNacinausij()
    {
        return $this->sloznost === self::SLOZNOST_NACINAUSIJ;
    }

    public function setSloznostToNacinausij()
    {
        $this->sloznost = self::SLOZNOST_NACINAUSIJ;
    }

    /**
     * @return bool
     */
    public function isSloznostSrednij()
    {
        return $this->sloznost === self::SLOZNOST_SREDNIJ;
    }

    public function setSloznostToSrednij()
    {
        $this->sloznost = self::SLOZNOST_SREDNIJ;
    }

    /**
     * @return bool
     */
    public function isSloznostProdvinutyj()
    {
        return $this->sloznost === self::SLOZNOST_PRODVINUTYJ;
    }

    public function setSloznostToProdvinutyj()
    {
        $this->sloznost = self::SLOZNOST_PRODVINUTYJ;
    }

    /**
     * @return bool
     */
    public function isSloznostObsij()
    {
        return $this->sloznost === self::SLOZNOST_OBSIJ;
    }

    public function setSloznostToObsij()
    {
        $this->sloznost = self::SLOZNOST_OBSIJ;
    }
}
