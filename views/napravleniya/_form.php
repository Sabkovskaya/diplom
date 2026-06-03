<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

?>

<div class="napravleniya-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="lk-text">Название</div>

    <?= $form->field($model, 'nazvanie')
        ->textInput(['placeholder' => 'Введите название'])
        ->label(false) ?>

    <div class="lk-text">Описание</div>

    <?= $form->field($model, 'opisanie')
        ->textarea([
            'rows' => 4,
            'placeholder' => 'Описание направления'
        ])
        ->label(false) ?>

    <div class="lk-text">Сложность</div>

    <?= $form->field($model, 'sloznost')
        ->dropDownList([
            'Лёгкая' => 'Лёгкая',
            'Средняя' => 'Средняя',
            'Сложная' => 'Сложная',
        ], [
            'prompt' => 'Выберите сложность'
        ])
        ->label(false) ?>

    <div class="lk-text">Длительность (мин)</div>

    <?= $form->field($model, 'dlitelnost')
        ->textInput(['placeholder' => '60'])
        ->label(false) ?>

    <div class="lk-text">Температура</div>

    <?= $form->field($model, 'temperatura')
        ->textInput(['placeholder' => '38'])
        ->label(false) ?>

    <div class="lk-text">Изображение</div>

    <?= $form->field($model, 'image')
        ->textInput(['placeholder' => 'example.jpg'])
        ->label(false) ?>

    <div style="margin-top:20px;">

        <?= Html::submitButton('Сохранить', [
            'class' => 'direction-btn'
        ]) ?>

    </div>

    <?php ActiveForm::end(); ?>

</div>



