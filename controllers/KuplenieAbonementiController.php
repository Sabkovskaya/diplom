<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\KuplenieAbonementi;
use app\models\User;
use app\models\Abonement;

class KuplenieAbonementiController extends Controller
{
    public function actionIndex()
    {
        $models = KuplenieAbonementi::find()
            ->with(['user', 'abonement'])
            ->all();

        return $this->render('index', [
            'models' => $models
        ]);
    }

    public function actionCreate()
    {
        $model = new KuplenieAbonementi();

        $users = User::find()->all();
        $abonements = Abonement::find()->all();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        return $this->render('create', [
            'model' => $model,
            'users' => $users,
            'abonements' => $abonements,
        ]);
    }
}


