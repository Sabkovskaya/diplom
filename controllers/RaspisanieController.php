<?php

namespace app\controllers;

use Yii;
use app\models\Raspisanie;
use app\models\Zapis;
use app\models\Teacher;
use app\models\Napravleniya;
use app\models\RaspisanieSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * RaspisanieController implements the CRUD actions for Raspisanie model.
 */
class RaspisanieController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Raspisanie models.
     *
     * @return string
     */
public function actionIndex($week = 0)
{
    $query = Raspisanie::find()
        ->with(['teacher.user', 'napravleniya'])
        ->orderBy([
            'weekday' => SORT_ASC,
            'nahalo' => SORT_ASC
        ]);

    return $this->render('index', [
        'raspisanie' => $query->all(),
        'week' => (int)$week,
    ]);
}


public function actionZapis($id, $week = 0)
{
    if (Yii::$app->user->isGuest) {
        return $this->redirect(['index']);
    }

    $rasp = Raspisanie::findOne($id);

    if (!$rasp || $rasp->mest <= 0) {
        return $this->redirect(['index']);
    }

    $exists = Zapis::find()
        ->where([
            'user_id' => Yii::$app->user->id,
            'raspisanie_id' => $id
        ])
        ->exists();

    if (!$exists) {

        $z = new Zapis();
        $z->user_id = Yii::$app->user->id;
        $z->raspisanie_id = $id;

        if ($z->save()) {

            $rasp->mest--;
            $rasp->save(false);
        }
    }

    return $this->redirect([
        'index',
        'week' => $week
    ]);
}

    /**
     * Displays a single Raspisanie model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Raspisanie model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Raspisanie();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Raspisanie model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Raspisanie model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Raspisanie model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Raspisanie the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Raspisanie::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

   public function actionCancel($id, $week = 0)
{
    if (Yii::$app->user->isGuest) {
        return $this->redirect(['index', 'week' => $week]);
    }

    $zapis = \app\models\Zapis::find()
        ->where([
            'user_id' => Yii::$app->user->id,
            'raspisanie_id' => $id
        ])
        ->one();

    if ($zapis) {

        $rasp = \app\models\Raspisanie::findOne($id);

        if ($rasp) {
            $rasp->mest = $rasp->mest + 1;
            $rasp->save(false);
        }

        $zapis->delete();
    }

    return $this->redirect(['index', 'week' => $week]);
}
public function beforeAction($action)
{
    $adminActions = ['create','update','delete'];

    if (in_array($action->id, $adminActions)) {

        if (Yii::$app->user->isGuest ||
            !in_array(Yii::$app->user->identity->role, ['admin', 'teacher'])) {
            throw new \yii\web\ForbiddenHttpException('Доступ запрещён');
        }
    }

    return parent::beforeAction($action);
}










}
