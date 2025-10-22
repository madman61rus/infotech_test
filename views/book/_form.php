<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Author;

/* @var $this yii\web\View */
/* @var $model app\models\Book */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="book-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'year_of_release')->textInput(['type' => 'number', 'min' => 1455, 'max' => date('Y')]) ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'isbn')->textInput(['maxlength' => true]) ?>

    <div class="mb-3">
        <label for="book-photofile" class="form-label">Фото книги</label>
        <input class="form-control" 
               type="file" 
               id="book-photofile" 
               name="Book[photoFile]" 
               accept="image/*"
               onchange="previewImage(this)">
        <div class="form-text">Поддерживаемые форматы: JPG, PNG, GIF. Максимальный размер: 5MB</div>
    </div>
    
    <?php if ($model->photo): ?>
        <div class="form-group">
            <label class="control-label">Текущее фото:</label>
            <div class="mt-2">
                <img id="current-photo" 
                     src="<?= Yii::getAlias('@web/uploads/books/') . $model->photo ?>" 
                     alt="Фото книги" 
                     class="img-thumbnail" 
                     style="max-width: 200px; max-height: 200px;">
            </div>
        </div>
    <?php endif; ?>
    
    <div id="image-preview" class="form-group" style="display: none;">
        <label class="control-label">Предварительный просмотр:</label>
        <div class="mt-2">
            <img id="preview-img" 
                 alt="Предварительный просмотр" 
                 class="img-thumbnail" 
                 style="max-width: 200px; max-height: 200px;">
        </div>
    </div>

    <div class="form-group field-book-authorids">
        <label class="control-label" for="book-authorids">Авторы</label>
        <select id="book-authorids" name="Book[authorIds][]" multiple class="form-control" style="width: 100%;">
            <?php 
            $selectedAuthors = Author::find()->where(['id' => (array)$model->authorIds])->all();
            foreach ($selectedAuthors as $author): ?>
                <option value="<?= $author->id ?>" selected>
                    <?= Html::encode($author->getFullName()) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <div class="help-block"><?= $model->getFirstError('authorIds') ?></div>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<?php
// Подключение Select2 CSS и JS
$this->registerCssFile('https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css');
$this->registerJsFile('https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js', [
    'depends' => [\yii\web\JqueryAsset::class]
]);

// CSS стили для предварительного просмотра и валидации
$this->registerCss('
.img-thumbnail {
    border: 1px solid #dee2e6;
    border-radius: 0.25rem;
    padding: 0.25rem;
    background-color: #fff;
}

#image-preview {
    animation: fadeIn 0.3s ease-in;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

/* Стили для ошибок валидации */
.field-book-title.has-error .form-control,
.field-book-year_of_release.has-error .form-control,
.field-book-authorids.has-error .form-control {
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

// Инициализация Select2 с AJAX-поиском
$this->registerJs('
$(document).ready(function() {
    $("#book-authorids").select2({
        placeholder: "Выберите авторов...",
        allowClear: true,
        multiple: true,
        minimumInputLength: 2,
        ajax: {
            url: "' . \yii\helpers\Url::to(['book/search-authors']) . '",
            dataType: "json",
            delay: 250,
            data: function (params) {
                return {
                    q: params.term
                };
            },
            processResults: function (data) {
                return {
                    results: data.results
                };
            },
            cache: true
        },
        width: "100%",
        language: {
            noResults: function() {
                return "Авторы не найдены";
            },
            searching: function() {
                return "Поиск...";
            },
            inputTooShort: function() {
                return "Введите 2 или более символов";
            },
            inputTooLong: function() {
                return "Введите не более 50 символов";
            },
            loadingMore: function() {
                return "Загрузка...";
            },
            maximumSelected: function() {
                return "Можно выбрать не более 10 авторов";
            }
        }
    });
});
');

// JavaScript для предварительного просмотра изображения
$this->registerJs('
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var preview = document.getElementById("preview-img");
            var previewContainer = document.getElementById("image-preview");
            
            if (preview && previewContainer) {
                preview.src = e.target.result;
                previewContainer.style.display = "block";
            }
        };
        
        reader.readAsDataURL(input.files[0]);
    }
}
');
?>
