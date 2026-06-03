<?php

use app\models\Otziv;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\OtzivSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Otzivs';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="otziv-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Otziv', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'user_id',
            'teacher_id',
            'reyting',
            'comment:ntext',
            //'status',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Otziv $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>

<?php if (\app\components\RoleHelper::isAdmin()): ?>

    <a href="/teacher/create">+ добавить тренера</a>
    <a href="/raspisanie/create">+ расписание</a>
    <a href="/napravleniya/create">+ направление</a>

<?php endif; ?>
</div>
