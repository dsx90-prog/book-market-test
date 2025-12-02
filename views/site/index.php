<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Каталог книг';
?>
<div class="site-index">

    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
        <h1 class="display-4">Добро пожаловать в каталог книг!</h1>
        <p class="lead">Система для хранения и управления книгами и авторами.</p>

        <p>
            <?= Html::a('Каталог книг', ['book/index'], ['class' => 'btn btn-lg btn-primary']) ?>
            <?= Html::a('Список авторов', ['author/index'], ['class' => 'btn btn-lg btn-success']) ?>
            <?= Html::a('ТОП-10 авторов', ['report/top-authors'], ['class' => 'btn btn-lg btn-warning']) ?>
        </p>
    </div>

    <div class="body-content">

        <div class="row">
            <div class="col-lg-4 mb-3">
                <h2>📚 Книги</h2>
                <p>Смотрите все книги, отсортированные по году и автору. Доступен поиск, детальная карточка, загрузка обложки. Авторизованные пользователи могут добавлять, редактировать и удалять книги.</p>
                <p><?= Html::a('Каталог книг &raquo;', ['book/index'], ['class' => 'btn btn-outline-primary']) ?></p>
            </div>
            <div class="col-lg-4 mb-3">
                <h2>✍️ Авторы</h2>
                <p>Информация об авторах. Можно подписаться на SMS-оповещение о новых книгах автора (для гостей). Авторизованные пользователи могут добавлять/изменять авторов.</p>
                <p><?= Html::a('Все авторы &raquo;', ['author/index'], ['class' => 'btn btn-outline-success']) ?></p>
            </div>
            <div class="col-lg-4 mb-3">
                <h2>📊 Отчёты</h2>
                <p>ТОП-10 авторов, выпустивших больше всего книг за выбранный год. Аналитика в один клик для всех.</p>
                <p><?= Html::a('Перейти к отчёту &raquo;', ['report/top-authors'], ['class' => 'btn btn-outline-warning']) ?></p>
            </div>
        </div>
        <hr class="my-5">
        <div class="row">
            <div class="col-lg-12 text-center">
                <p class="mt-4 text-muted">
                    <?php if (Yii::$app->user->isGuest): ?>
                        Для полного доступа войдите.<br>
                        Демо-логин: <code>admin</code> / Пароль: <code>admin</code> или <code>demo</code> / <code>demo</code>
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </div>
</div>