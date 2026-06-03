<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Добавить акцию';

$isAdmin = !Yii::$app->user->isGuest
    && Yii::$app->user->identity->role === 'admin';

if (!$isAdmin) {
    throw new \yii\web\ForbiddenHttpException('Доступ запрещён');
}

?>

<div class="lk">

    <h1 class="lk-title">Добавить акцию</h1>

    <div class="lk-card" style="max-width:700px; margin:0 auto;">

        <?php $form = ActiveForm::begin(); ?>

        <div class="lk-text">Название акции</div>

        <?= $form->field($model, 'nazvanie')
            ->textInput([
                'placeholder' => 'Введите название'
            ])
            ->label(false) ?>

        <div class="lk-text">Описание</div>

        <?= $form->field($model, 'opisanie')
            ->textarea([
                'rows' => 5,
                'placeholder' => 'Описание акции'
            ])
            ->label(false) ?>

        <div class="lk-text">Картинка</div>

        <?= $form->field($model, 'image')
            ->textInput([
                'placeholder' => 'example.jpg'
            ])
            ->label(false) ?>

        <div style="margin-top:20px; text-align:center;">

            <?= Html::submitButton('Сохранить', [
                'class' => 'direction-btn',
                'style' => '
                    padding:14px 30px;
                    border-radius:30px;
                    font-size:16px;
                '
            ]) ?>

        </div>

        <?php ActiveForm::end(); ?>

    </div>

</div>



