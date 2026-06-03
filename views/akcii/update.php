<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Akcii $model */

$this->title = 'Update Akcii: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Akciis', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="akcii-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
