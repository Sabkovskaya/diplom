<?php

use yii\helpers\Url;
use yii\helpers\Html;

$userId = Yii::$app->user->isGuest
    ? null
    : Yii::$app->user->id;

$weekOffset = (int)$week;
$monday = strtotime("monday this week +{$weekOffset} week");

$days = [];
for ($i = 0; $i < 5; $i++) {
    $date = strtotime("+$i day", $monday);

    $days[$i + 1] = [
        'name' => ['Пн','Вт','Ср','Чт','Пт'][$i],
        'date' => date('d.m', $date)
    ];
}

$times = [];
foreach ($raspisanie as $r) {
    $times[] = substr($r->nahalo, 0, 5);
}

$times = array_unique($times);
sort($times);

function isPast($monday, $weekday, $time)
{
    $dayDate = strtotime("+" . ($weekday - 1) . " day", $monday);
    $dt = strtotime(date('Y-m-d', $dayDate) . " " . $time);

    return $dt < time();
}

?>

<div class="crm-page">
<div class="crm-schedule">

<h1 class="section-title">Расписание</h1>

<div class="week-nav">
    <a href="?week=<?= $weekOffset - 1 ?>">← Назад</a>

    <span>
        <?= date('d.m', $monday) ?>
        -
        <?= date('d.m', strtotime('+4 day', $monday)) ?>
    </span>

    <a href="?week=<?= $weekOffset + 1 ?>">Вперёд →</a>
</div>

<div class="crm-days">

    <div class="time-col"></div>

    <?php foreach ($days as $day): ?>
        <div class="day-col">
            <?= $day['name'] ?>
            <small><?= $day['date'] ?></small>
        </div>
    <?php endforeach; ?>

</div>

<div class="crm-grid">

<?php foreach ($times as $time): ?>

    <div class="crm-row">

        <div class="time-cell">
            <?= $time ?>
        </div>

        <?php foreach ($days as $dayNumber => $day): ?>

            <div class="cell">

                <?php foreach ($raspisanie as $item): ?>

                    <?php if (
                        $item->weekday == $dayNumber &&
                        substr($item->nahalo, 0, 5) == $time
                    ): ?>

                        <?php
                        $zapisExists = $userId
                            ? \app\models\Zapis::find()
                                ->where([
                                    'user_id' => $userId,
                                    'raspisanie_id' => $item->id
                                ])
                                ->exists()
                            : false;

                        $past = isPast($monday, $dayNumber, $time);
                        ?>

                        <div class="lesson <?= $past ? 'past' : '' ?>">

                            <div class="title">
                                <?= $item->napravleniya->nazvanie ?>
                            </div>

                            <div class="meta">
                                <?= $item->teacher->user->fio ?>
                            </div>

                            <div class="meta">
                                <?= date('H:i', strtotime($item->nahalo)) ?>
                                -
                                <?= date('H:i', strtotime($item->konec)) ?>
                            </div>

                            <div class="meta">
                                <?= $item->napravleniya->sloznost ?>
                            </div>

                            <div class="spots">
                                Осталось: <?= $item->mest ?>
                            </div>

                            <div class="action">

                                <?php if (\app\components\RoleHelper::isAdmin()): ?>

                                    <a href="/raspisanie/update?id=<?= $item->id ?>">✏️ Редактировать</a>

                                    <a href="/raspisanie/delete?id=<?= $item->id ?>"
                                       onclick="return confirm('Удалить занятие?')">
                                        🗑 Удалить
                                    </a>

                                <?php endif; ?>

                                <?php if ($past): ?>

                                    <span class="btn disabled">Прошло</span>

                                <?php elseif ($zapisExists): ?>

                                    <span class="btn success">✓ Записаны</span>

                                    <a class="cancel-x"
                                       href="<?= Url::to([
                                           'cancel',
                                           'id' => $item->id,
                                           'week' => $weekOffset
                                       ]) ?>">✕</a>

                                <?php elseif ($item->mest <= 0): ?>

                                    <span class="btn disabled">Нет мест</span>

                                <?php elseif (Yii::$app->user->isGuest): ?>

                                    <span class="btn disabled">Войдите для записи</span>

                                <?php else: ?>

                                    <?= Html::a(
                                        'Записаться',
                                        ['/raspisanie/zapis',
                                            'id' => $item->id,
                                            'week' => $weekOffset
                                        ],
                                        ['class' => 'btn']
                                    ) ?>

                                <?php endif; ?>

                            </div>

                        </div>

                    <?php endif; ?>

                <?php endforeach; ?>


                                </div>

        <?php endforeach; ?>

    </div>

<?php endforeach; ?> 




</div>

</div>
</div>