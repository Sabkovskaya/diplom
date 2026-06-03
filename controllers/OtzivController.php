<?php

namespace app\controllers;
use Yii;
use app\models\Otziv;
use app\models\OtzivSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * OtzivController implements the CRUD actions for Otziv model.
 */
class OtzivController extends Controller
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
     * Lists all Otziv models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new OtzivSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Otziv model.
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
     * Creates a new Otziv model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate($teacher_id)
{
    $model = new Otziv();

    if ($model->load(Yii::$app->request->post())) {

        $model->user_id = Yii::$app->user->id;
        $model->teacher_id = $teacher_id;
        $model->created_at = date('Y-m-d H:i:s');
        $model->status = 'На рассмотрении';

       if ($model->save()) {

    Yii::$app->session->setFlash(
        'success',
        'Ваш отзыв будет опубликован после прохождения модерации!'
    );

    return $this->redirect(['/profile/index']);
}

        var_dump($model->errors);
        die();
    }

 $teacher = \app\models\Teacher::findOne($teacher_id);

return $this->render('create', [
    'model' => $model,
    'teacher' => $teacher,
]);



}
    /**
     * Updates an existing Otziv model.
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
     * Deletes an existing Otziv model.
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
     * Finds the Otziv model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Otziv the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Otziv::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
 public function beforeAction($action)
{
    $adminActions = ['delete', 'update', 'index']; // только админ

    if (
        in_array($action->id, $adminActions) &&
        (
            Yii::$app->user->isGuest ||
            Yii::$app->user->identity->role !== 'admin'
        )
    ) {
        throw new \yii\web\ForbiddenHttpException('Доступ запрещён');
    }

    return parent::beforeAction($action);
}


}
