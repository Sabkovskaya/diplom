<?php if (!Yii::$app->user->isGuest &&
\app\components\RoleHelper::isAdmin()): ?>

    <a href="/kuplenie-abonementi/update?id=<?= $k->id ?>">✏️</a>

    <a href="/kuplenie-abonementi/delete?id=<?= $k->id ?>"
       onclick="return confirm('Удалить?')">
       🗑
    </a>

<?php endif; ?>