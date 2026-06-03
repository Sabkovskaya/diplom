<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

?>

<div class="lk-card">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'user_id')->textInput() ?>

    <?= $form->field($model, 'opisanie')->textarea(['rows' => 4]) ?>

    <?= $form->field($model, 'obrazovanie')
        ->textarea([
            'rows' => 3,
            'placeholder' => 'Введите образование преподавателя'
        ]) ?>

    <?= $form->field($model, 'staz')->textInput() ?>

    <?= $form->field($model, 'reiting')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', [
            'class' => 'review-btn'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>