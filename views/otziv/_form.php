<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Otziv $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="otziv-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'user_id')->textInput() ?>

    <?= $form->field($model, 'teacher_id')->textInput() ?>

    <?= $form->field($model, 'reyting')->textInput() ?>

    <?= $form->field($model, 'comment')->textarea(['rows' => 6]) ?>


    <?= $form->field($model, 'status')->dropDownList([ 'На рассмотрении' => 'На рассмотрении', 'Отклонен' => 'Отклонен', 'Опубликован' => 'Опубликован', ], ['prompt' => '']) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
