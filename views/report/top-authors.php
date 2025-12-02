<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ArrayDataProvider */
/* @var $year int */

$this->title = 'ТОП 10 авторов за ' . $year . ' год';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="report-top-authors">

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="panel panel-default">
        <div class="panel-heading">
            <h3 class="panel-title">Выбрать год</h3>
        </div>
        <div class="panel-body">
            <form method="get" action="<?= Url::to(['report/top-authors']) ?>" class="form-inline">
                <div class="form-group">
                    <label for="year">Год:</label>
                    <input type="number" 
                           id="year" 
                           name="year" 
                           class="form-control" 
                           value="<?= Html::encode($year) ?>" 
                           min="1900" 
                           max="<?= date('Y') ?>"
                           style="width: 100px;">
                </div>
                <button type="submit" class="btn btn-primary">Показать</button>
            </form>
        </div>
    </div>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
                'attribute' => 'full_name',
                'label' => 'Автор',
                'format' => 'html',
                'value' => function ($data) {
                    return Html::a($data['full_name'], ['author/view', 'id' => $data['id']]);
                },
            ],
            [
                'attribute' => 'books_count',
                'label' => 'Количество книг за ' . $year . ' год',
            ],
        ],
    ]); ?>

</div>


