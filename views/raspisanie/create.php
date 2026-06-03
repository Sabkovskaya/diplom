<?php

use yii\helpers\Html;

$this->title = 'Добавление занятия';
?>

<div class="teachers-page">

    <h1 class="teachers-title">
        Добавление занятия
    </h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>


