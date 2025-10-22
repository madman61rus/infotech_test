<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Author */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="author-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => 50]) ?>

    <?= $form->field($model, 'lastname')->textInput(['maxlength' => 50]) ?>

    <?= $form->field($model, 'surname')->textInput(['maxlength' => 50]) ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<?php
// CSS стили для валидации
$this->registerCss('
/* Стили для ошибок валидации */
.field-author-name.has-error .form-control,
.field-author-lastname.has-error .form-control,
.field-author-surname.has-error .form-control {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}

.help-block {
    color: #dc3545;
    font-size: 0.875em;
    margin-top: 0.25rem;
}

/* Подсветка полей с ошибками */
.has-error .form-control {
    border-color: #dc3545 !important;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
}

.has-error .control-label {
    color: #dc3545;
}
');
?>
