<?php

use yii\helpers\Html;

$this->title = 'Редактирование абонемента';

?>

<div class="lk">

    <h1 class="lk-title">
        Редактирование абонемента
    </h1>

    <div class="lk-card" style="max-width:700px; margin:0 auto;">

        <?= $this->render('_form', [
            'model' => $model,
        ]) ?>

    </div>

</div>



