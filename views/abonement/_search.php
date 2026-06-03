<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\AbonementSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="abonement-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'nazvanie') ?>

    <?= $form->field($model, 'opisanie') ?>

    <?= $form->field($model, 'price') ?>

    <?= $form->field($model, 'kov_vo_zatytiy') ?>

    <?php // echo $form->field($model, 'srok') ?>


    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
