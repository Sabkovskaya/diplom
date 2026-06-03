<?php

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);

$user = Yii::$app->user->identity;
$role = $user->role ?? null;

?>

<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
<meta charset="<?= Yii::$app->charset ?>">
<title><?= Html::encode($this->title) ?></title>

<link rel="stylesheet" href="/css/style.css">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">

<?php $this->head() ?>
</head>

<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<header>

<?php
NavBar::begin([
'brandLabel' => Html::img('/img/logo.png', ['class' => 'navbar-logo']),
'brandUrl' => Yii::$app->homeUrl,
'options' => ['class' => 'navbar navbar-expand-md fixed-top']
]);

$menuItems = [];

/* ===================== ГОСТЬ ===================== */
if (Yii::$app->user->isGuest) {

$menuItems = [
['label' => 'Направления', 'url' => ['/napravleniya/index']],
['label' => 'Преподаватели', 'url' => ['/teacher/index']],
['label' => 'Акции', 'url' => ['/akcii/index']],
['label' => 'Абонементы', 'url' => ['/abonement/index']],
['label' => 'Расписание', 'url' => ['/raspisanie/index']],
['label' => 'Вход', 'url' => ['/site/login']],
['label' => 'Регистрация', 'url' => ['/site/register']],
];
}

/* ===================== АДМИН ===================== */
elseif ($role === 'admin') {

$menuItems = [
['label' => 'Админ панель', 'url' => ['/admin/index']],


['label' => 'Выход', 'url' => ['/site/logout'],
'linkOptions' => ['data-method' => 'post']],
];
}

/* ===================== ПРЕПОДАВАТЕЛЬ ===================== */
elseif ($role === 'teacher') {

$menuItems = [
['label' => 'Мой кабинет', 'url' => ['/teacher-cabinet/index']],
['label' => 'Расписание', 'url' => ['/raspisanie/index']],
['label' => 'Выход', 'url' => ['/site/logout'],
'linkOptions' => ['data-method' => 'post']],
];
}

/* ===================== USER ===================== */
else {

$menuItems = [
['label' => 'Направления', 'url' => ['/napravleniya/index']],
['label' => 'Преподаватели', 'url' => ['/teacher/index']],
['label' => 'Акции', 'url' => ['/akcii/index']],
['label' => 'Абонементы', 'url' => ['/abonement/index']],
['label' => 'Расписание', 'url' => ['/raspisanie/index']],
['label' => 'Личный кабинет', 'url' => ['/profile/index']],

['label' => 'Выход', 'url' => ['/site/logout'],
'linkOptions' => ['data-method' => 'post']],
];
}

echo Nav::widget([
'options' => ['class' => 'navbar-nav ms-auto'],
'items' => $menuItems,
]);

NavBar::end();
?>

</header>

<main class="flex-shrink-0">
<div class="container">

<?php if (!empty($this->params['breadcrumbs'])): ?>
<?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs']]) ?>
<?php endif; ?>

<?= Alert::widget() ?>
<?= $content ?>

</div>
</main>

<footer class="footer">
<div class="footer-container">

<div class="footer-block">
<div class="footer-logo">Энергия тепла</div>
<div class="footer-desc">Студия горячей йоги в Санкт-Петербурге</div>
<div class="footer-copy">© <?= date('Y') ?> Все права защищены</div>
</div>

<div class="footer-block">
<div class="footer-title">Контакты</div>
<div class="footer-item">📞 +7 (999) 999-99-99</div>
<div class="footer-item">📧 energy@yoga.ru</div>
<div class="footer-item">📍 г. Санкт-Петербург, ул. Ленсовета, д. 20</div>
</div>

</div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>