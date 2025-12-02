<?php

use app\models\Subscription;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $searchModel app\models\SubscriptionSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $authors yii\widgets\ActiveForm */

$this->title = 'Подписки';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="subscription-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить подписку', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php Pjax::begin(); ?>
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
                'id',
                [
                    'attribute' => 'author_id',
                    'value' => function (Subscription $model) {
                        return $model->author ? $model->author->full_name : null;
                    },
                    'filter' => Html::activeDropDownList($searchModel, 'author_id',
                        ArrayHelper::map($authors, 'id', 'full_name'),
                        ['prompt' => 'Выберите автора...']
                    ),
                ],
                'phone',
                [
                    'attribute' => 'created_at',
                    'format' => 'datetime',
                    'filter' => \kartik\date\DatePicker::widget([
                        'model' => $searchModel,
                        'attribute' => 'created_at',
                        'options' => ['placeholder' => 'Выберите дату...'],
                        'pluginOptions' => [
                            'autoclose' => true,
                            'format' => 'yyyy-mm-dd',
                            'todayHighlight' => true,
                        ]
                    ]),
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'template' => '{view} {delete}',
                ],
            ],
        ]); ?>
    <?php Pjax::end(); ?>
</div>
