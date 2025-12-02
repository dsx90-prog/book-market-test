<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\models\BookSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Каталог книг';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (!Yii::$app->user->isGuest): ?>
            <?= Html::a('Добавить книгу', ['create'], ['class' => 'btn btn-success']) ?>
        <?php endif; ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
                'attribute' => 'cover_image',
                'format' => 'html',
                'value' => function ($model) {
                    $url = $model->cover_image 
                        ? Yii::getAlias('@web/uploads/books/' . $model->cover_image)
                        : Yii::getAlias('@web/images/no-cover.png');
                    return Html::img($url, ['width' => 50]);
                },
                'filter' => false,
            ],
            'title',
            'year',
            'isbn',
            [
                'attribute' => 'author_name',
                'label' => 'Авторы',
                'value' => function ($model) {
                    return implode(', ', yii\helpers\ArrayHelper::getColumn($model->authors, 'full_name'));
                },
            ],

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>


