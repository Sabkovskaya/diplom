<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\NapravleniyaSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="napravleniya-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'nazvanie') ?>

    <?= $form->field($model, 'opisanie') ?>

    <?= $form->field($model, 'image') ?>

    <?= $form->field($model, 'sloznost') ?>

    <?php // echo $form->field($model, 'dlitelnost') ?>

    <?php // echo $form->field($model, 'temperatura') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
