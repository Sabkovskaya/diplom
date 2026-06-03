<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Авторизация';

?>

<div class="auth-page">

    <div class="auth-card">

        <div class="auth-title">
            Вход
        </div>

        <?php $form = \yii\widgets\ActiveForm::begin(); ?>

            <?= $form->field($model, 'username')->textInput(['placeholder' => 'Логин'])->label(false) ?>

            <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Пароль'])->label(false) ?>

            <button type="submit" class="auth-btn">
                Войти
            </button>
            <div class="auth-switch">

    Ещё не зарегистрированы?

    <a href="/site/register">
        Регистрация
    </a>

</div>

        <?php \yii\widgets\ActiveForm::end(); ?>

    </div>

</div>


