<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Teacher;
use yii\web\NotFoundHttpException;

class TeacherController extends Controller
{
    public function actionIndex()
    {
        $teachers = Teacher::find()
            ->with('user')
            ->all();

        return $this->render('index', [
            'teachers' => $teachers,
        ]);
    }

    public function actionCreate()
    {
        $model = new Teacher();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['/teacher/index']);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = Teacher::findOne($id);

        if (!$model) {
            throw new NotFoundHttpException('Преподаватель не найден');
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['/teacher/index']);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function beforeAction($action)
    {
        $adminActions = ['create','update','delete'];

        if (in_array($action->id, $adminActions)) {

            if (Yii::$app->user->isGuest ||
                Yii::$app->user->identity->role !== 'admin') {
                throw new \yii\web\ForbiddenHttpException('Доступ запрещён');
            }
        }

        return parent::beforeAction($action);
    }
}


