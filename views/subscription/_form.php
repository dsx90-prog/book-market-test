<?php

use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\MaskedInput;

/* @var $this yii\web\View */
/* @var $model app\models\Subscription */
/* @var $form yii\widgets\ActiveForm */
/* @var $authors \app\models\Author[] */
?>

<div class="subscription-form">
    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'author_id')->widget(Select2::class, [
        'data' => ArrayHelper::map($authors, 'id', 'full_name'),
        'options' => ['placeholder' => 'Выберите автора...'],
        'pluginOptions' => [
            'allowClear' => true
        ],
    ]) ?>

    <?= $form->field($model, 'phone')->widget(MaskedInput::class, [
        'mask' => '+7 (999) 999-99-99',
    ]) ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
