<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;


?>
<div class="auth-page">

    <div class="auth-card">

        <div class="auth-title">
            Регистрация
        </div>

        <?php $form = \yii\widgets\ActiveForm::begin(); ?>

            <?= $form->field($model, 'username')->textInput(['placeholder' => 'Логин'])->label(false) ?>

            <?= $form->field($model, 'fio')->textInput(['placeholder' => 'ФИО'])->label(false) ?>

            <?= $form->field($model, 'birzhday')->input('date')->label(false) ?>

            <?= $form->field($model, 'email')->textInput(['placeholder' => 'Email'])->label(false) ?>

            <?= $form->field($model, 'phone')->textInput(['placeholder' => 'Телефон'])->label(false) ?>

            <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Пароль'])->label(false) ?>

            <button type="submit" class="auth-btn">
                Зарегистрироваться
            </button>

            <div class="auth-switch">

    Уже зарегистрированы?

    <a href="/site/login">
        Войти
    </a>

</div>
        <?php \yii\widgets\ActiveForm::end(); ?>

    </div>

</div>