<?php

use yii\helpers\Url;

$this->title = 'Направления';

$isAdmin = !Yii::$app->user->isGuest && Yii::$app->user->identity->role === 'admin';

?>

<section class="directions-page">

    <div class="container">

        <div class="section-title">
            Направления
        </div>

        <div class="directions-grid">

            <?php foreach ($napravleniya as $item): ?>

                <div class="direction-card">

                    <div class="direction-image-wrapper">

                        <img src="/img/<?= $item->image ?>"
                             class="direction-image"
                             alt="">

                        <div class="direction-overlay">
                            <p><?= $item->opisanie ?></p>
                        </div>

                    </div>

                    <div class="direction-content">

                        <h3><?= $item->nazvanie ?></h3>

                        <div class="direction-info">
                            <span>Сложность: <?= $item->sloznost ?></span>
                            <span>Длительность: <?= $item->dlitelnost ?> мин</span>
                            <span>Температура: <?= $item->temperatura ?>°</span>
                        </div>

                        <a href="<?= Url::to(['/raspisanie/index']) ?>"
                           class="direction-btn">
                            Записаться
                        </a>

                        <!-- АДМИН КНОПКИ ВНУТРИ КАРТОЧКИ -->
                        <?php if ($isAdmin): ?>

                            <div class="admin-actions">

                                <a class="admin-edit"
                                   href="/napravleniya/update?id=<?= $item->id ?>">
                                    ✏️ Редактировать
                                </a>

                                <a class="admin-delete"
                                   href="/napravleniya/delete?id=<?= $item->id ?>"
                                   onclick="return confirm('Удалить направление?')">
                                    🗑 Удалить
                                </a>

                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

        <!-- ОДНА КНОПКА ВНИЗУ -->
        <?php if ($isAdmin): ?>

            <div style="text-align:center; margin-top:40px;">

                <a href="/napravleniya/create"
                   class="direction-btn">
                    + Добавить направление
                </a>

            </div>

        <?php endif; ?>

    </div>

</section>



