<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\KuplenieAbonementi;
use app\models\Otziv;
use app\models\Posehenie;
use app\models\Zapis;

class ProfileController extends Controller
{
    public function actionIndex()
    {
        $userId = Yii::$app->user->id;

        $abonements = KuplenieAbonementi::find()
            ->with('abonement')
            ->where(['user_id' => $userId])
            ->all();

        $reviews = Otziv::find()
            ->with('teacher.user')
            ->where(['user_id' => $userId])
            ->all();

        $zapis = Zapis::find()
            ->with(['raspisanie.napravleniya', 'raspisanie.teacher.user'])
            ->where(['user_id' => $userId])
            ->all();

        $poseheniya = Posehenie::find()
            ->with(['raspisanie.napravleniya', 'teacher.user'])
            ->where(['user_id' => $userId])
            ->all();

        return $this->render('index', [
            'abonements' => $abonements,
            'reviews' => $reviews,
            'zapis' => $zapis,
            'poseheniya' => $poseheniya,
        ]);
    }

    public function beforeAction($action)
    {
        if (Yii::$app->user->isGuest) {
            throw new \yii\web\ForbiddenHttpException('Необходимо авторизоваться');
        }

        return parent::beforeAction($action);
    }
}



