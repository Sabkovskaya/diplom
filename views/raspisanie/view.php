<?php
use yii\helpers\Url;

$userId = Yii::$app->user->id;
?>

<h1 class="section-title">Расписание</h1>

<!-- ДНИ -->
<div class="schedule-days">
    <?php for ($i = 0; $i < 7; $i++): ?>
        <?php $d = date('Y-m-d', strtotime("+$i day")); ?>
        <a class="day-btn <?= ($d == $date) ? 'active' : '' ?>"
           href="<?= Url::to(['index', 'date' => $d]) ?>">
            <?= date('d.m', strtotime($d)) ?>
        </a>
    <?php endfor; ?>
</div>

<!-- РАСПИСАНИЕ -->
<div class="schedule-wrapper">

<?php foreach ($raspisanie as $item): ?>

<?php
$zapisExists = $userId
    ? \app\models\Zapis::find()
        ->where(['user_id' => $userId, 'raspisanie_id' => $item->id])
        ->exists()
    : false;
?>

<!-- ДАТА -->

    <div class="schedule-date">
        <?= date('d.m (D)', strtotime($item->data)) ?>
    </div>

<?php endif; ?>

<!-- СТРОКА -->
<div class="schedule-row">

    <div><?= date('H:i', strtotime($item->nahalo)) ?></div>

    <div>
        <b><?= $item->napravleniya->nazvanie ?></b>
    </div>

    <div>
        <?= $item->teacher->user->fio ?>
    </div>

    <div>
        <?= $item->napravleniya->sloznost ?? '—' ?>
    </div>

    <div>
        <?= $item->napravleniya->temperatura ?? '—' ?>°C
    </div>

    <div>
        <?= $item->mest ?> мест
    </div>

    <div class="action">

        <?php if (Yii::$app->user->isGuest): ?>

            <a class="btn-book" href="/site/login">
                Записаться
            </a>

        <?php elseif ($zapisExists): ?>

            <span class="btn-book success">
                ✓ Вы записаны
            </span>

        <?php elseif ($item->mest <= 0): ?>

            <span class="btn-book disabled">
                Нет мест
            </span>

        <?php else: ?>

            <a class="btn-book" href="/raspisanie/zapis?id=<?= $item->id ?>">
                Записаться
            </a>

        <?php endif; ?>

    </div>

</div>

<?php endforeach; ?>

</div>