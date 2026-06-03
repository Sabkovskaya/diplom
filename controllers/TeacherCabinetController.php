<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Teacher;
use app\models\Otziv;
use app\models\Raspisanie;

class TeacherCabinetController extends Controller
{
    public function actionIndex()
    {
        $teacher = Teacher::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->one();

        if (!$teacher) {
            throw new \yii\web\NotFoundHttpException('Преподаватель не найден');
        }

        // ЗАНЯТИЯ ЗА МЕСЯЦ
        $lessons = Raspisanie::find()
            ->where(['teacher_id' => $teacher->id])
            ->andWhere([
                'between',
                'data',
                date('Y-m-d', strtotime('-1 month')),
                date('Y-m-d')
            ])
            ->orderBy(['data' => SORT_DESC])
            ->all();

        // ОТЗЫВЫ
        $reviews = Otziv::find()
            ->where([
                'teacher_id' => $teacher->id,
                'status' => 'Опубликован'
            ])
            ->all();

        // РЕЙТИНГ (СЧИТАЕМ ИЗ ОТЗЫВОВ)
        $rating = Otziv::find()
            ->where([
                'teacher_id' => $teacher->id,
                'status' => 'Опубликован'
            ])
            ->average('reyting');

        return $this->render('index', [
            'teacher' => $teacher,
            'lessons' => $lessons,
            'reviews' => $reviews,
            'rating' => round($rating ?: 0, 1),
        ]);
    }
}



