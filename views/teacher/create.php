<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Добавить преподавателя';

?>

<div class="lk">

    <h1 class="lk-title">
        Добавить преподавателя
    </h1>

    <div class="lk-card" style="max-width:700px; margin:0 auto;">

        <div class="lk-text">
            ID пользователя
        </div>

        <?php $form = ActiveForm::begin(); ?>

        <?= $form->field($model, 'user_id')
            ->textInput(['placeholder' => 'Введите ID пользователя'])
            ->label(false) ?>

        <div class="lk-text">
            Описание
        </div>

        <?= $form->field($model, 'opisanie')
            ->textarea([
                'rows' => 4,
                'placeholder' => 'Описание преподавателя'
            ])
            ->label(false) ?>

        <div class="lk-text">
            Стаж (лет)
        </div>

        <?= $form->field($model, 'staz')
            ->textInput(['placeholder' => 'Стаж'])
            ->label(false) ?>

        <div class="lk-text">
            Рейтинг
        </div>

        <?= $form->field($model, 'reiting')
            ->textInput(['placeholder' => '0 - 5'])
            ->label(false) ?>

<div class="lk-text">
    Образование
</div>

<?= $form->field($model, 'obrazovanie')
    ->textarea([
        'rows' => 4,
        'placeholder' => 'Например: РГУФКСМиТ, Yoga Alliance, курсы...'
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



