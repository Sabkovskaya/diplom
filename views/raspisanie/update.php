<?php

use yii\helpers\Html;


$this->title = 'Редактировать занятие';

?>

<div class="lk">

    <h1 class="lk-title">
        Редактировать занятие
    </h1>

    <div class="lk-card" style="max-width:700px; margin:0 auto;">

        <?= $this->render('_form', [
            'model' => $model,
        ]) ?>

    </div>

</div>




