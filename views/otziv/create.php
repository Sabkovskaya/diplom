<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;


?>

<div class="review-page">

    <h1 class="teachers-title">
    Оставить отзыв
</h1>


  

    <div class="review-teacher">
        <span>Преподаватель:</span>
        <strong><?= $teacher->user->fio ?></strong>
    </div>

    <div class="review-card">

        <?php $form = ActiveForm::begin(); ?>

        <?= $form->field($model, 'reyting')->dropDownList([
            5 => '⭐⭐⭐⭐⭐',
            4 => '⭐⭐⭐⭐',
            3 => '⭐⭐⭐',
            2 => '⭐⭐',
            1 => '⭐',
        ], [
            'prompt' => 'Выберите оценку'
        ]) ?>

        <?= $form->field($model, 'comment')->textarea([
            'rows' => 6,
            'placeholder' => 'Расскажите, как прошло занятие...'
        ]) ?>

        <div class="form-group">
            <?= Html::submitButton('Отправить отзыв', ['class' => 'review-btn']) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>
</div>

