<?php
use yii\helpers\Url;
use app\models\User;

$isAdmin = !Yii::$app->user->isGuest
&& Yii::$app->user->identity->role === 'admin';
?>

<div class="lk">

<h1 class="lk-title">Личный кабинет</h1>


<!-- ТЕКУЩИЙ ПОЛЬЗОВАТЕЛЬ -->
<div class="lk-card">

<div class="lk-card-title">
<?= Yii::$app->user->identity->fio ?>
</div>

<div class="lk-text">
Дата рождения: <?= Yii::$app->user->identity->birzhday ?>
</div>

<div class="lk-text">
Email: <?= Yii::$app->user->identity->email ?>
</div>

<div class="lk-text">
Телефон: <?= Yii::$app->user->identity->phone ?>
</div>

</div>
<h2 class="lk-section-title">Мои абонементы</h2>

<div class="lk-grid">

<?php if (!empty($abonements)): ?>

    <?php foreach ($abonements as $a): ?>

        <div class="lk-card">

            <div class="lk-card-title">
                <?= $a->abonement->nazvanie ?? 'Абонемент' ?>
            </div>


            <div class="lk-text">
                Куплен: <?= $a->data_pokupki ? date ('d.m.Y', strtotime ($a->data_pokupki)) : '-' ?>
            </div>

        </div>

    <?php endforeach; ?>

<?php else: ?>

    <div class="lk-text">
        Абонементы не найдены
    </div>

<?php endif; ?>

</div>


<!-- ЗАПИСИ -->
<h2 class="lk-section-title">Мои записи</h2>

<?php if (!empty($zapis)): ?>

<div class="lk-grid">
<?php foreach ($zapis as $z): ?>
    <div class="lk-card">

        <div class="lk-card-title">
            <?= $z->raspisanie->napravleniya->nazvanie ?>
        </div>

        <div class="lk-text">
            Тренер: <?= $z->raspisanie->teacher->user->fio ?>
        </div>

        <div class="lk-text">
            <?= $z->raspisanie->data ?>
            <?= substr($z->raspisanie->nahalo,0,5) ?> - <?= substr($z->raspisanie->konec,0,5) ?>
        </div>

    </div>
<?php endforeach; ?>
</div>

<?php else: ?>

<div class="lk-text">
    У вас пока нет записей на занятия
</div>

<?php endif; ?>

<!-- ПОСЕЩЕНИЯ -->
<h2 class="lk-section-title">Мои посещения</h2>

<?php if (!empty($poseheniya)): ?>

<div class="lk-grid">

<?php foreach ($poseheniya as $p): ?>

    <?php
    $hasReview = \app\models\Otziv::find()
        ->where([
            'user_id' => Yii::$app->user->id,
            'teacher_id' => $p->teacher_id
        ])
        ->exists();
    ?>

    <div class="lk-card">

        <div class="lk-card-title">
            <?= $p->raspisanie->napravleniya->nazvanie ?>
        </div>

        <div class="lk-text">
            Дата: <?= $p->raspisanie->data ?>
        </div>

        <div class="lk-text">
            Тренер: <?= $p->teacher->user->fio ?>
        </div>

        <div class="lk-text">
            Посещение: <?= $p->data_poseheniya ?>
        </div>

        <div style="margin-top:10px;">

            <?php if ($hasReview): ?>

                <span class="btn success">
                    Отзыв оставлен
                </span>

            <?php else: ?>

                <a class="btn"
                   href="<?= \yii\helpers\Url::to([
                       '/otziv/create',
                       'teacher_id' => $p->teacher_id
                   ]) ?>">
                    Оставить отзыв
                </a>

            <?php endif; ?>

        </div>

    </div>

<?php endforeach; ?>

</div>

<?php else: ?>

<div class="lk-text">
    У вас пока нет посещений
</div>

<?php endif; ?>






<!-- АДМИН: ПОЛЬЗОВАТЕЛИ -->
<?php if ($isAdmin): ?>

<h2 class="lk-section-title">Пользователи</h2>

<div class="lk-grid">

<?php foreach (User::find()->all() as $u): ?>

<div class="lk-card">

<div class="lk-card-title">
<?= $u->fio ?>
</div>

<div class="lk-text">
<?= $u->email ?>
</div>

<div class="lk-text">
<?= $u->phone ?>
</div>

<div class="lk-text">
Роль: <?= $u->role ?>
</div>


<h2 class="lk-section-title">Мои записи на занятия</h2>

<div class="lk-grid">

<?php foreach ($zapis as $z): ?>

    <div class="lk-card">

        <div class="lk-card-title">
            <?= $z->raspisanie->napravleniya->nazvanie ?>
        </div>

        <div class="lk-text">
            Тренер:
            <?= $z->raspisanie->teacher->user->fio ?>
        </div>

        <div class="lk-text">
            Дата:
            <?= $z->raspisanie->data ?>
        </div>

        <div class="lk-text">
            Время:
            <?= substr($z->raspisanie->nahalo,0,5) ?>
            -
            <?= substr($z->raspisanie->konec,0,5) ?>
        </div>

    </div>

<?php endforeach; ?>

</div>

<h2 class="lk-section-title">Мои отзывы</h2>

<div class="lk-grid">

<?php foreach ($reviews as $review): ?>

    <div class="lk-card">

        <div class="lk-text">
            Оценка: ⭐ <?= $review->reyting ?>
        </div>

        <div class="lk-text">
            <?= $review->comment ?>
        </div>

        <div class="lk-text">
            Статус:
            <?= $review->status ?>
        </div>

    </div>

<?php endforeach; ?>

</div>

<h2 class="lk-section-title">Посещения</h2>

<div class="lk-grid">

<?php foreach ($poseheniya as $p): ?>

    <div class="lk-card">

        <div class="lk-card-title">
            <?= $p->raspisanie->napravleniya->nazvanie ?>
        </div>

        <div class="lk-text">
            Тренер:
            <?= $p->teacher->user->fio ?>
        </div>

        <div class="lk-text">
            Посещение:
            <?= $p->data_poseheniya ?>
        </div>

    </div>

<?php endforeach; ?>

</div>

<!-- КНОПКИ (КАК НА ДРУГИХ СТРАНИЦАХ) -->
<div class="admin-actions" style="margin-top:auto;">

<a class="admin-edit"
href="<?= Url::to(['/user/update', 'id' => $u->id]) ?>">
✏️ Редактировать
</a>

<a class="admin-delete"
href="<?= Url::to(['/user/delete', 'id' => $u->id]) ?>"
onclick="return confirm('Удалить пользователя?')">
🗑 Удалить
</a>

</div>

</div>

<?php endforeach; ?>

</div>
<?php
$abonement = \app\models\KuplenieAbonementi::find()
    ->where(['user_id' => Yii::$app->user->id])
    ->orderBy(['id' => SORT_DESC])
    ->one();
?>

<div class="lk-card">
    <div class="lk-card-title">Абонемент</div>

    <div class="lk-text">
        Осталось занятий:
        <b><?= $abonement ? $abonement->ostatok : 0 ?></b>
    </div>
</div>
<?php endif; ?>

</div>