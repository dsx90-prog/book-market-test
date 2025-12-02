<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;
use kartik\select2\Select2;

/* @var $this yii\web\View */
/* @var $model app\models\Book */
/* @var $form yii\bootstrap5\ActiveForm */
/* @var $authors array */
?>

<div class="book-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'year')->textInput() ?>

    <?= $form->field($model, 'isbn')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'author_ids')->widget(Select2::class, [
        'data' => $authors,
        'options' => ['placeholder' => 'Выберите авторов...', 'multiple' => true],
        'pluginOptions' => [
            'allowClear' => true
        ],
    ]) ?>

    <?= $form->field($model, 'imageFile')->fileInput()->label('Фото обложки') ?>

    <?php if ($model->cover_image): ?>
        <div class="form-group">
            <label>Текущая обложка:</label><br>
            <?php 
                $url = Yii::getAlias('@web/uploads/books/' . $model->cover_image);
            ?>
            <?= Html::img($url, ['width' => 200, 'class' => 'img-thumbnail']) ?>
        </div>
    <?php endif; ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>


