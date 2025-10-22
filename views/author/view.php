<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Author */

$this->title = $model->getFullName();
$this->params['breadcrumbs'][] = ['label' => 'Авторы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="author-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Вы уверены, что хотите удалить этого автора?',
                'method' => 'post',
            ],
        ]) ?>
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#subscribeModal">
            <i class="bi bi-bell"></i> Подписаться на уведомления
        </button>
    </p>

    <?= \yii\widgets\DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'name',
            'lastname',
            'surname',
            'fullName',
            'created_at:datetime',
            'updated_at:datetime',
        ],
    ]) ?>


</div>

<!-- Модальное окно для подписки -->
<div class="modal fade" id="subscribeModal" tabindex="-1" aria-labelledby="subscribeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="subscribeModalLabel">
                    <i class="bi bi-bell"></i> Подписка на уведомления
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
                <p>Подпишитесь на уведомления о новых книгах автора <strong><?= Html::encode($model->getFullName()) ?></strong></p>
                
                <?php $form = \yii\widgets\ActiveForm::begin([
                    'id' => 'subscribe-form',
                    'action' => ['/author/subscribe', 'id' => $model->id],
                    'method' => 'post'
                ]); ?>
                
                <div class="mb-3">
                    <label for="phone" class="form-label">Номер телефона</label>
                    <input type="tel" class="form-control" id="phone" name="phone" 
                           placeholder="+7 (999) 123-45-67" maxlength="18" required>
                    <div class="form-text">Введите номер в международном формате</div>
                </div>
                
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i>
                    <small>На указанный номер будет отправлено SMS с подтверждением подписки</small>
                </div>
                
                <?php \yii\widgets\ActiveForm::end(); ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-primary" onclick="submitSubscribe()">
                    <i class="bi bi-send"></i> Подписаться
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Форматирование номера телефона для России
function formatPhoneNumber(input) {
    let value = input.value.replace(/\D/g, ''); // Убираем все нецифровые символы
    
    // Ограничиваем длину (максимум 11 цифр для России)
    if (value.length > 11) {
        value = value.substring(0, 11);
    }
    
    // Форматируем номер
    if (value.length === 0) {
        input.value = '';
    } else if (value.length <= 1) {
        input.value = '+7';
    } else if (value.length <= 4) {
        input.value = '+7 (' + value.substring(1);
    } else if (value.length <= 7) {
        input.value = '+7 (' + value.substring(1, 4) + ') ' + value.substring(4);
    } else if (value.length <= 9) {
        input.value = '+7 (' + value.substring(1, 4) + ') ' + value.substring(4, 7) + '-' + value.substring(7);
    } else {
        input.value = '+7 (' + value.substring(1, 4) + ') ' + value.substring(4, 7) + '-' + value.substring(7, 9) + '-' + value.substring(9);
    }
}

function submitSubscribe() {
    const phoneInput = document.getElementById('phone');
    const phone = phoneInput.value;
    const form = document.getElementById('subscribe-form');
    
    if (!phone) {
        alert('Пожалуйста, введите номер телефона');
        return;
    }
    
    // Валидация российского номера
    const cleanPhone = phone.replace(/\D/g, '');
    if (cleanPhone.length !== 11 || !cleanPhone.startsWith('7')) {
        alert('Пожалуйста, введите корректный российский номер телефона');
        return;
    }
    
    // Отправляем очищенный номер
    phoneInput.value = '+' + cleanPhone;
    form.submit();
}

// Добавляем обработчик форматирования
document.addEventListener('DOMContentLoaded', function() {
    const phoneInput = document.getElementById('phone');
    phoneInput.addEventListener('input', function() {
        formatPhoneNumber(this);
    });
    
    // Предотвращаем ввод нецифровых символов (кроме + в начале)
    phoneInput.addEventListener('keypress', function(e) {
        const char = String.fromCharCode(e.which);
        if (!/\d/.test(char) && char !== '+' && e.which !== 8 && e.which !== 46) {
            e.preventDefault();
        }
    });
});
</script>
