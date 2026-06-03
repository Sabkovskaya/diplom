<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{
    public static function tableName()
    {
        return 'user';
    }

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username]);
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return null;
    }

    public function validateAuthKey($authKey)
    {
        return false;
    }

    public function validatePassword($password)
    {
        return  $this->password === $password;
       
    }
public function rules()
{
    return [

        // ОБЯЗАТЕЛЬНЫЕ ПОЛЯ
        [['username', 'password', 'fio', 'birzhday', 'email', 'phone'], 'required',
            'message' => 'Поле обязательно для заполнения'
        ],

        // USERNAME
        ['username', 'unique',
            'message' => 'Такой логин уже существует'
        ],

        ['username',
            'match',
            'pattern' => '/^[a-zA-Z0-9_]+$/',
            'message' =>
                'Логин только на английском, цифры и _'
        ],

        ['username',
            'string',
            'min' => 4,
            'max' => 20
        ],

        // ПАРОЛЬ
        ['password',
            'string',
            'min' => 6,
            'message' =>
                'Пароль минимум 6 символов'
        ],

        // ФИО
        ['fio',
            'match',
            'pattern' =>
                '/^[А-Яа-яЁё]+\s[А-Яа-яЁё]+\s[А-Яа-яЁё]+$/u',
            'message' =>
                'Введите ФИО полностью'
        ],

        // EMAIL
        ['email',
            'email',
            'message' =>
                'Введите корректный email'
        ],

        ['email',
            'unique',
            'message' =>
                'Такой email уже зарегистрирован'
        ],

        // ТЕЛЕФОН
        ['phone',
            'match',
            'pattern' =>
                '/^\+7\d{10}$/',
            'message' =>
                'Введите телефон в формате +79999999999'
        ],

        // СОВЕРШЕННОЛЕТИЕ
        ['birzhday', function ($attribute) {

            $birthDate = strtotime($this->$attribute);
            $today = strtotime(date('Y-m-d'));

            $age = date('Y', $today - $birthDate) - 1970;

            if ($birthDate > $today) {

                $this->addError(
                    $attribute,
                    'Дата рождения не может быть из будущего'
                );
            }

            if ($age < 18) {

                $this->addError(
                    $attribute,
                    'Регистрация только с 18 лет'
                );
            }
        }],
    ];
}
public function attributeLabels()
{
    return [

        'username' => 'Логин',

        'password' => 'Пароль',

        'fio' => 'ФИО',

        'birzhday' => 'Дата рождения',

        'email' => 'Электронная почта',

        'phone' => 'Телефон',
    ];
}



}