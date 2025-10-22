<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Author;
use app\widgets\MultiSelect;

/* @var $this yii\web\View */
/* @var $model app\models\Book */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="book-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'year_of_release')->textInput() ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'isbn')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'photo')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'authorIds')->widget(MultiSelect::class, [
        'data' => ArrayHelper::map(Author::find()->all(), 'id', 'fullName'),
        'ajaxUrl' => \yii\helpers\Url::to(['book/search-authors']),
        'pluginOptions' => [
            'placeholder' => 'Выберите авторов...',
            'allowClear' => true,
            'multiple' => true,
            'minimumInputLength' => 2,
        ],
    ])->label('Авторы') ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
