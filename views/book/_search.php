<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\BookSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="book-search">
    <?php $form = ActiveForm::begin([
        'action' => ['catalog'],
        'method' => 'get',
        'options' => ['class' => 'row g-3']
    ]); ?>

    <div class="col-md-6">
        <?= $form->field($model, 'title')->textInput([
            'placeholder' => 'Поиск по названию книги...',
            'class' => 'form-control'
        ])->label(false) ?>
    </div>

    <div class="col-md-4">
        <?= $form->field($model, 'year_of_release')->textInput([
            'placeholder' => 'Год издания...',
            'class' => 'form-control'
        ])->label(false) ?>
    </div>

    <div class="col-md-2">
        <div class="d-grid">
            <?= Html::submitButton('<i class="bi bi-search"></i> Поиск', [
                'class' => 'btn btn-primary'
            ]) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>
