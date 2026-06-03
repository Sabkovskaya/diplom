<?php

use yii\grid\GridView;
use yii\helpers\Html;

$this->title = 'Пользователи';

?>

<div class="lk">

    <h1 class="lk-title">Пользователи</h1>

    <div class="lk-card">

        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,

            'columns' => [

                'id',
                'username',
                'fio',
                'email',
                'phone',
                'role',

                [
                    'class' => 'yii\grid\ActionColumn',
                    'header' => 'Действия',
                    'template' => '{update} {delete}',

                    'buttons' => [

                        'update' => function ($url) {
                            return Html::a('Редактировать', $url);
                        },

                        'delete' => function ($url) {
                            return Html::a('Удалить', $url, [
                                'data-confirm' => 'Удалить пользователя?',
                                'data-method' => 'post'
                            ]);
                        },

                    ],

                ],

            ],
        ]); ?>

    </div>

</div>



