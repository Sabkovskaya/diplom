<?php

$this->title = 'Проверка отзывов';

?>

<div class="lk">

    <h1 class="lk-title">
        Проверка отзывов
    </h1>

    <div class="lk-grid">

        <?php foreach ($reviews as $r): ?>

            <div class="lk-card">

                <div class="lk-card-title">
                    <?= $r->teacher->user->fio ?>
                </div>

                <div class="lk-text">
                    ⭐ Оценка: <?= $r->reyting ?>/5
                </div>

                <div class="lk-text">
                    <?= $r->comment ?>
                </div>

                <div class="lk-text">
                    Статус: <?= $r->status ?>
                </div>

             <?php if ($r->status === 'На рассмотрении'): ?>

    <div class="admin-actions">

        <a class="admin-edit"
           href="/admin/approve-review?id=<?= $r->id ?>">
            Одобрить
        </a>

        <a class="admin-delete"
           href="/admin/reject-review?id=<?= $r->id ?>"
           onclick="return confirm('Отклонить отзыв?')">
            Отклонить
        </a>

    </div>

<?php endif; ?>

            </div>

        <?php endforeach; ?>

    </div>

</div>


