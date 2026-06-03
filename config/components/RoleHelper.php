<?php

namespace app\components;

use Yii;

class RoleHelper
{
    public static function user()
    {
        return Yii::$app->user->isGuest ? null : Yii::$app->user->identity;
    }

    public static function role()
    {
        return self::user() ? self::user()->role : null;
    }

    public static function isGuest()
    {
        return Yii::$app->user->isGuest;
    }

    public static function isAdmin()
    {
        return self::role() === 'admin';
    }

    public static function isTeacher()
    {
        return self::role() === 'teacher';
    }

    public static function isUser()
    {
        return self::role() === 'user';
    }
}


