<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Napravleniya $model */

$this->title = 'Добавить направление';

?>

<div class="lk">

    <h1 class="lk-title">
        Добавить направление
    </h1>

    <div class="lk-card" style="max-width:700px; margin:0 auto;">

        <?= $this->render('_form', [
            'model' => $model,
        ]) ?>

    </div>

</div>



