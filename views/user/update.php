<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\User $model */

$this->title = 'Редактирование пользователя';

?>

<div class="lk">

    <h1 class="lk-title">
        Редактирование пользователя
    </h1>

    <div class="lk-card" style="max-width:700px; margin:0 auto;">

        <div class="lk-text">
            ID: <?= $model->id ?>
        </div>

        <?php $form = ActiveForm::begin(); ?>

        <div class="lk-text">Логин</div>
        <?= $form->field($model, 'username')
            ->textInput(['class' => 'form-control'])
            ->label(false) ?>

        <div class="lk-text">Пароль</div>
        <?= $form->field($model, 'password')
            ->passwordInput(['class' => 'form-control'])
            ->label(false) ?>

        <div class="lk-text">ФИО</div>
        <?= $form->field($model, 'fio')
            ->textInput(['class' => 'form-control'])
            ->label(false) ?>

        <div class="lk-text">Email</div>
        <?= $form->field($model, 'email')
            ->textInput(['class' => 'form-control'])
            ->label(false) ?>

        <div class="lk-text">Телефон</div>
        <?= $form->field($model, 'phone')
            ->textInput(['class' => 'form-control'])
            ->label(false) ?>

        <div class="lk-text">Дата рождения</div>
        <?= $form->field($model, 'birzhday')
            ->textInput(['type' => 'date', 'class' => 'form-control'])
            ->label(false) ?>

        <div class="lk-text">Роль</div>
        <?= $form->field($model, 'role')
            ->dropDownList([
                'user' => 'Пользователь',
                'teacher' => 'Преподаватель',
                'admin' => 'Администратор',
            ], ['class' => 'form-control'])
            ->label(false) ?>

        <div style="margin-top:20px; display:flex; gap:10px;">

            <?= Html::submitButton('Сохранить', [
                'class' => 'direction-btn'
            ]) ?>

            <a href="/user/index" class="direction-btn">
                Назад
            </a>

        </div>

        <?php ActiveForm::end(); ?>

    </div>

</div>


