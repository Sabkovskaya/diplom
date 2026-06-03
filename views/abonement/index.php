<?php

use yii\helpers\Url;

$this->title = 'Абонементы';

$isAdmin = !Yii::$app->user->isGuest
    && Yii::$app->user->identity->role === 'admin';

?>

<div class="abonement-page">

    <h1 class="abonement-title">
        Абонементы
    </h1>

    <div class="abonement-list">

        <?php foreach($abonements as $abonement): ?>

            <div class="abonement-item">

                <div class="abonement-left">

                    <div class="abonement-name">
                        <?= $abonement->nazvanie ?>
                    </div>

                    <div class="abonement-description">
                        <?= $abonement->opisanie ?>
                    </div>

                </div>

                <div class="abonement-center">

                    <div class="abonement-count">
                        <?= $abonement->kov_vo_zatytiy ?> занятий
                    </div>

                    <div class="abonement-srok">
                        <?= $abonement->srok ?> дней
                    </div>

                </div>

                <div class="abonement-right">

                    <div class="abonement-price">
                        <?= number_format($abonement->price, 0, '', ' ') ?> ₽
                    </div>

                    <div class="abonement-badge">
                        Оплата в студии
                    </div>

                    <!-- АДМИН КНОПКИ (КАК НА ДРУГИХ СТРАНИЦАХ) -->
                    <?php if ($isAdmin): ?>

                        <div class="admin-actions">

                            <a class="admin-edit"
                               href="<?= Url::to(['/abonement/update', 'id' => $abonement->id]) ?>">
                                ✏️ Редактировать
                            </a>

                            <a class="admin-delete"
                               href="<?= Url::to(['/abonement/delete', 'id' => $abonement->id]) ?>"
                               onclick="return confirm('Удалить абонемент?')">
                                🗑 Удалить
                            </a>

                        </div>

                    <?php endif; ?>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

    <div class="abonement-payments">

        Оплата абонементов производится в студии:
        наличными, банковской картой или переводом.

    </div>

    <!-- КНОПКА ДОБАВИТЬ -->
    <?php if ($isAdmin): ?>

        <div style="text-align:center; margin-top:40px;">

            <a href="<?= Url::to(['/abonement/create']) ?>"
               class="direction-btn">
                + Добавить абонемент
            </a>

        </div>

    <?php endif; ?>

</div>


