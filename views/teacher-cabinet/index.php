<?php

$this->title = 'Кабинет преподавателя';

?>

<div class="lk">

    <h1 class="lk-title">
        Кабинет преподавателя
    </h1>

    <div class="lk-card">

        <div class="lk-card-title">
            <?= $teacher->user->fio ?>
        </div>

        <div class="lk-text">
            Стаж: <?= $teacher->staz ?> лет
        </div>

        <div class="lk-text">
            Рейтинг: ⭐ <?= $rating ?: 0 ?>
        </div>

        <div class="lk-text">
            Образование:
            <?= $teacher->obrazovanie ?>
        </div>

    </div>

    <h2 class="lk-section-title">
        Проведённые занятия за последний месяц
    </h2>

    <div class="lk-grid">

        <?php foreach ($lessons as $lesson): ?>

            <div class="lk-card">

                <div class="lk-card-title">
                    <?= $lesson->napravleniya->nazvanie ?>
                </div>

                <div class="lk-text">
                    <?= date(
                        'd.m.Y',
                        strtotime($lesson->data)
                    ) ?>
                </div>

                <div class="lk-text">
                    <?= substr($lesson->nahalo,0,5) ?>
                    -
                    <?= substr($lesson->konec,0,5) ?>
                </div>

                <div class="lk-text">
                    Свободных мест:
                    <?= $lesson->mest ?>
                </div>

            </div>

        <?php endforeach; ?>

    </div>

    <h2 class="lk-section-title">
        Отзывы
    </h2>

    <div class="lk-grid">

        <?php foreach ($reviews as $review): ?>

            <div class="lk-card">

                <div class="lk-text">
                    ⭐ <?= $review->reyting ?>/5
                </div>

                <div class="lk-text">
                    <?= $review->comment ?>
                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>


