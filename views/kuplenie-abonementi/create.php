<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

$this->title = 'Назначить абонемент';

?>

<div class="lk">

    <h1 class="lk-title">
        Назначить абонемент
    </h1>

    <div class="lk-card" style="max-width:700px; margin:0 auto;">

        <?php $form = ActiveForm::begin(); ?>

        <div class="lk-text">Пользователь</div>

        <?= $form->field($model, 'user_id')
            ->dropDownList(
                ArrayHelper::map($users, 'id', 'fio'),
                ['prompt' => 'Выберите пользователя']
            )
            ->label(false) ?>

        <div class="lk-text">Абонемент</div>

        <?= $form->field($model, 'abonement_id')
            ->dropDownList(
                ArrayHelper::map($abonements, 'id', 'nazvanie'),
                ['prompt' => 'Выберите абонемент']
            )
            ->label(false) ?>

        <div class="lk-text">Остаток занятий</div>

        <?= $form->field($model, 'ostatok')
            ->textInput([
                'placeholder' => 'Можно оставить пустым'
            ])
            ->label(false) ?>

        <div style="margin-top:20px;">

            <?= Html::submitButton('Сохранить', [
                'class' => 'direction-btn'
            ]) ?>

        </div>

        <?php ActiveForm::end(); ?>

    </div>

</div>


