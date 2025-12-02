<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\grid\GridView;
use yii\data\ActiveDataProvider;
use yii\widgets\MaskedInput;

/* @var $this yii\web\View */
/* @var $model app\models\Author */
/* @var $subscriptionModel app\models\Subscription */

$this->title = $model->full_name;
$this->params['breadcrumbs'][] = ['label' => 'Авторы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);

$booksDataProvider = new ActiveDataProvider([
    'query' => $model->books,
    'pagination' => [
        'pageSize' => 10,
    ],
]);

$subscriptionsDataProvider = new ActiveDataProvider([
    'query' => $model->subscriptions,
    'pagination' => [
        'pageSize' => 10,
    ],
]);
?>
<div class="author-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (!Yii::$app->user->isGuest): ?>
            <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Вы уверены, что хотите удалить этого автора?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'full_name',
            'created_at:datetime',
            'updated_at:datetime',
        ],
    ]) ?>

    <h2>Книги автора</h2>

    <?= GridView::widget([
        'dataProvider' => $booksDataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'title',
            'year',
            'isbn',
            [
                'class' => 'yii\grid\ActionColumn',
                'controller' => 'book',
            ],
        ],
    ]); ?>

    <hr>

    <h3><?= Html::a('Подписчики', [
            '/subscription/index',
            'SubscriptionSearch[author_id]' => $model->id
    ])?></h3>

    <?= GridView::widget([
            'dataProvider' => $subscriptionsDataProvider,
            'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],
                    'phone',
                    [
                            'class' => 'yii\grid\ActionColumn',
                            'controller' => 'subscriptions',
                            'template' => '{view} {delete}',
                    ],
            ],
    ]); ?>

    <hr>

    <div class="subscription-form">
        <h3>Подписаться на новые книги автора</h3>
        <p>Введите ваш номер телефона, чтобы получать уведомления о новых книгах этого автора.</p>

        <?php $form = yii\bootstrap5\ActiveForm::begin([
            'id' => 'subscription-form',
            'action' => ['subscription/create'],
            'method' => 'post',
            'layout' => 'horizontal',
            'fieldConfig' => [
                'horizontalCssClasses' => [
                    'label' => 'col-sm-2',
                    'wrapper' => 'col-sm-10',
                    'error' => '',
                    'hint' => '',
                ],
            ],
        ]); ?>

        <?= $form->field($subscriptionModel, 'phone')->widget(MaskedInput::class, [
                'mask' => '+7 (999) 999-99-99',
        ]) ?>

        <?= $form->field($subscriptionModel, 'author_id')->hiddenInput()->label(false) ?>

        <div class="form-group">
            <div class="offset-sm-2 col-sm-10">
                <?= Html::submitButton('Подписаться', ['class' => 'btn btn-primary']) ?>
            </div>
        </div>

        <?php yii\bootstrap5\ActiveForm::end(); ?>
    </div>

</div>


