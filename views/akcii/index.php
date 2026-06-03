<?php

use yii\helpers\Url;

$this->title = 'Акции';

$isAdmin = !Yii::$app->user->isGuest
    && Yii::$app->user->identity->role === 'admin';

?>

<section class="directions-page">

    <div class="container">

        <div class="section-title">
            Акции
        </div>

        <div class="directions-grid">

            <?php foreach ($akcii as $item): ?>

                <div class="direction-card">

                    <div class="direction-image-wrapper">

                        <img src="/img/<?= $item->image ?>"
                             class="direction-image"
                             alt="">

                    </div>

                    <div class="direction-content">

                        <h3><?= $item->nazvanie ?></h3>

                        <!-- ТЕКСТ ПОД НАЗВАНИЕМ -->
                        <div class="direction-info">
                            <span><?= $item->opisanie ?></span>
                        </div>

                     

                        <?php if ($isAdmin): ?>

                            <div class="admin-actions">

                                <a class="admin-edit"
                                   href="<?= Url::to(['/akcii/update', 'id' => $item->id]) ?>">
                                    ✏️ Редактировать
                                </a>

                                <a class="admin-delete"
                                   href="<?= Url::to(['/akcii/delete', 'id' => $item->id]) ?>"
                                   onclick="return confirm('Удалить акцию?')">
                                    🗑 Удалить
                                </a>

                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

        <?php if ($isAdmin): ?>

            <div style="text-align:center; margin-top:40px;">

                <a href="<?= Url::to(['/akcii/create']) ?>"
                   class="direction-btn">
                    + Добавить акцию
                </a>

            </div>

        <?php endif; ?>

    </div>

</section>



