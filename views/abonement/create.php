<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Abonement $model */

$this->title = 'Create Abonement';
$this->params['breadcrumbs'][] = ['label' => 'Abonements', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="abonement-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
