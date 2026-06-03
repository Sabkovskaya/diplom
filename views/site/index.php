<?php

/** @var yii\web\View $this */

$this->title = 'Энергия тепла';
?>

<div class="site-index">

    <!-- HERO -->

    <div class="hero">

        <!-- Видео можно потом вернуть -->
        <!--
        <video autoplay muted loop playsinline>
            <source src="/video/yoga.mp4" type="video/mp4">
        </video>
        -->

        <div class="hero-overlay"></div>

        <div class="hero-content">

            <h1>
                Энергия тепла
            </h1>

            <p>
                Пространство горячей йоги,
                где тело становится сильнее,
                а разум — спокойнее.
            </p>

            <a href="/raspisanie/index" class="hero-btn">
                Записаться на занятие
            </a>

        </div>

    </div>

    <!-- КАРУСЕЛЬ -->

<section class="studio-section">

    <div class="container">

        <div class="section-title">
            Пространство студии
        </div>

        <div id="studioCarousel"
             class="carousel slide"
             data-bs-ride="carousel"
             data-bs-interval="3000">

            <div class="carousel-inner">

                <!-- 1 -->

                <div class="carousel-item active">

                    <img src="/img/3.jpg"
                         class="carousel-image"
                         alt="">

                    <div class="carousel-text">

                        <h3>
                            Комфортный зал со всем необходимым оборудованием
                        </h3>

                    </div>

                </div>

                <!-- 2 -->

                <div class="carousel-item ">

                    <img src="/img/1.jpg"
                         class="carousel-image"
                         alt="">

                    <div class="carousel-text">

                        <h3>
                            Просторные душевые кабинки
                            со средствами личной гигиены
                        </h3>

                    </div>

                </div>

                <!-- 3 -->

                <div class="carousel-item ">

                    <img src="/img/4.jpg"
                         class="carousel-image"
                         alt="">

                    <div class="carousel-text">

                        <h3>
                            Раздельные раздевалки
                            с индивидуальными шкафчиками
                        </h3>

                    </div>

                </div>

            </div>

            <!-- СТРЕЛКИ -->

            <button class="carousel-control-prev"
                    type="button"
                    data-bs-target="#studioCarousel"
                    data-bs-slide="prev">

                <span class="carousel-control-prev-icon"></span>

            </button>

            <button class="carousel-control-next"
                    type="button"
                    data-bs-target="#studioCarousel"
                    data-bs-slide="next">

                <span class="carousel-control-next-icon"></span>

            </button>

        </div>

    </div>

</section>

<!-- АКЦИИ -->

<section class="promo-section">

    <div class="container">

        <div class="section-title">
            Акции
        </div>

        <div class="promo-cards">

            <!-- 1 -->

            <a href="<?= \yii\helpers\Url::to(['/akcii/index']) ?>"
               class="promo-card">

                <img src="/img/7.jpg" alt="">

                <div class="promo-content">

                    <h3>
                        Акция «Приведи друга»
                    </h3>

                </div>

            </a>

            <!-- 2 -->

            <a href="<?= \yii\helpers\Url::to(['/akcii/index']) ?>"
               class="promo-card">

                <img src="/img/9.jpg" alt="">

                <div class="promo-content">

                    <h3>
                        Акция «Йога для молодежи»
                    </h3>

                </div>

            </a>

            <!-- 3 -->

            <a href="<?= \yii\helpers\Url::to(['/akcii/index']) ?>"
               class="promo-card">

                <img src="/img/6.jpg" alt="">

                <div class="promo-content">

                    <h3>
                        Акция «Йога для возрастных людей»
                    </h3>

                </div>

            </a>

        </div>

    </div>

</section>
<?php if (
    !Yii::$app->user->isGuest &&
    \app\components\RoleHelper::isAdmin()
): ?>


<?php endif; ?>
</div>


