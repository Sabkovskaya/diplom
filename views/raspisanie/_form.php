<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>

<div class="lk-card" style="max-width:700px;margin:0 auto;">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'teacher_id')
        ->textInput()
        ->label('ID преподавателя') ?>

    <?= $form->field($model, 'napravlenie_id')
        ->textInput()
        ->label('ID направления') ?>

    <?= $form->field($model, 'data')
        ->input('date')
        ->label('Дата занятия') ?>

    <?= $form->field($model, 'nahalo')
        ->input('time')
        ->label('Время начала') ?>

    <?= $form->field($model, 'konec')
        ->input('time')
        ->label('Время окончания') ?>

    <?= $form->field($model, 'mest')
        ->textInput()
        ->label('Количество мест') ?>

    <div style="margin-top:20px;">

        <?= Html::submitButton(
            'Сохранить занятие',
            ['class' => 'lk-btn']
        ) ?>

    </div>

    <?php ActiveForm::end(); ?>

</div>