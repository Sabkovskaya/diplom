<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;

class AdminController extends Controller
{
    public function beforeAction($action)
    {
        if (Yii::$app->user->isGuest || Yii::$app->user->identity->role !== 'admin') {
            throw new ForbiddenHttpException('Доступ запрещён');
        }

        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        return $this->render('index');
    }
    public function actionReviews()
{
    $reviews = \app\models\Otziv::find()
        ->with('teacher.user')
        ->orderBy(['id' => SORT_DESC])
        ->all();

    return $this->render('reviews', [
        'reviews' => $reviews
    ]);
}
public function actionApproveReview($id)
{
    $review = \app\models\Otziv::findOne($id);

    if ($review) {
        $review->status = 'Опубликован';
        $review->save(false);
    }

    return $this->redirect(['/admin/reviews']);
}

public function actionRejectReview($id)
{
    $review = \app\models\Otziv::findOne($id);

    if ($review) {
        $review->status = 'Отклонен';
        $review->save(false);
    }

    return $this->redirect(['/admin/reviews']);
}



}


