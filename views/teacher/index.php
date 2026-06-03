<?php

use yii\helpers\Url;

$this->title = 'Преподаватели';

$isAdmin = !Yii::$app->user->isGuest
    && Yii::$app->user->identity->role === 'admin';

?>

<div class="teachers-page">

    <h1 class="teachers-title">
        Преподаватели
    </h1>

    <div class="teachers-grid">

        <?php foreach ($teachers as $teacher): ?>

            <div class="teacher-card">

                <?php
                $photo = '';

                if ($teacher->id == 1) $photo = 'p5.jpg';
                elseif ($teacher->id == 2) $photo = 'p3.jpg';
                elseif ($teacher->id == 3) $photo = 'p4.jpg';
                elseif ($teacher->id == 4) $photo = 'p1.jpg';
                elseif ($teacher->id == 5) $photo = 'p2.jpg';
                ?>

                <img src="/img/<?= $photo ?>" class="teacher-photo">

                <div class="teacher-content">

                    <h2 class="teacher-name">
                        <?= $teacher->user->fio ?>
                    </h2>

                    <div class="teacher-direction">

                        <?php
                        if ($teacher->id == 1) {
                            echo 'Хатха-виньяса • Пауэр-йога';
                        } elseif ($teacher->id == 2) {
                            echo 'Бикрам-йога • Пауэр-йога • Хатха-йога';
                        } elseif ($teacher->id == 3) {
                            echo 'Аэройога • Виньяса • Йога-нидра';
                        } elseif ($teacher->id == 4) {
                            echo 'Хатха-йога • Стретчинг • Пилатес';
                        } elseif ($teacher->id == 5) {
                            echo 'Пилатес • Йога 50+ • Йога для молодёжи';
                        }
                        ?>

                    </div>

                    <div class="teacher-description">
                        <?= $teacher->opisanie ?>
                    </div>

                    <div class="teacher-info">

                        <div class="teacher-info-item">
                            <span>Стаж</span>
                            <?= $teacher->staz ?> лет
                        </div>

                        <div class="teacher-info-item">
                            <span>Рейтинг</span>
                          <?php
$avgRating = \app\models\Otziv::find()
    ->where([
        'teacher_id' => $teacher->id,
        'status' => 'Опубликован'
    ])
    ->average('reyting');
?>

⭐ <?= $avgRating ? round($avgRating, 1) : '0' ?>




                        </div>

                    </div>

                    <!-- АДМИН КНОПКИ ВНУТРИ КАРТОЧКИ -->
                    <?php if ($isAdmin): ?>

                        <div class="admin-actions">

                           <a class="admin-edit"
   href="<?= \yii\helpers\Url::to(['/teacher/update', 'id' => $teacher->id]) ?>">
    ✏️ Редактировать
</a>



                            <a class="admin-delete"
                               href="/teacher/delete?id=<?= $teacher->id ?>"
                               onclick="return confirm('Удалить преподавателя?')">
                                🗑 Удалить
                            </a>

                        </div>

                    <?php endif; ?>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

    <!-- КНОПКА ДОБАВИТЬ ВНИЗУ -->
    <?php if ($isAdmin): ?>

        <div style="text-align:center; margin-top:40px;">

            <a href="/teacher/create"
               class="direction-btn">
                + Добавить преподавателя
            </a>

        </div>

    <?php endif; ?>

</div>



