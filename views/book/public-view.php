<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\Book */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Каталог книг', 'url' => ['catalog']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="book-public-view">
    <div class="row">
        <!-- Левая колонка - изображение -->
        <div class="col-lg-4 col-md-5 mb-4">
            <div class="card h-100">
                <?php if ($model->photo): ?>
                    <img src="<?= Url::to('@web/uploads/books/' . $model->photo) ?>" 
                         class="card-img-top" 
                         alt="<?= Html::encode($model->title) ?>"
                         style="height: 400px; object-fit: cover;">
                <?php else: ?>
                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                         style="height: 400px;">
                        <i class="bi bi-book" style="font-size: 5rem; color: #6c757d;"></i>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Правая колонка - информация -->
        <div class="col-lg-8 col-md-7">
            <div class="card h-100">
                <div class="card-body">
                    <h1 class="card-title display-4 mb-3"><?= Html::encode($model->title) ?></h1>
                    
                    <!-- Авторы -->
                    <?php if ($model->authorsString): ?>
                        <div class="mb-3">
                            <h5 class="text-muted mb-2">
                                <i class="bi bi-person-fill"></i> Авторы
                            </h5>
                            <p class="fs-5"><?= Html::encode($model->authorsString) ?></p>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Год издания -->
                    <?php if ($model->year_of_release): ?>
                        <div class="mb-3">
                            <h5 class="text-muted mb-2">
                                <i class="bi bi-calendar-fill"></i> Год издания
                            </h5>
                            <p class="fs-5"><?= $model->year_of_release ?></p>
                        </div>
                    <?php endif; ?>
                    
                    <!-- ISBN -->
                    <?php if ($model->isbn): ?>
                        <div class="mb-3">
                            <h5 class="text-muted mb-2">
                                <i class="bi bi-upc-scan"></i> ISBN
                            </h5>
                            <p class="fs-5 font-monospace"><?= Html::encode($model->isbn) ?></p>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Описание -->
                    <?php if ($model->description): ?>
                        <div class="mb-4">
                            <h5 class="text-muted mb-3">
                                <i class="bi bi-file-text-fill"></i> Описание
                            </h5>
                            <div class="fs-5 lh-lg">
                                <?= nl2br(Html::encode($model->description)) ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Кнопки действий -->
                    <div class="d-flex gap-2 mt-4">
                        <?= Html::a('<i class="bi bi-arrow-left"></i> Назад к каталогу', ['catalog'], [
                            'class' => 'btn btn-outline-secondary'
                        ]) ?>
                        
                        <?php if (!Yii::$app->user->isGuest): ?>
                            <?= Html::a('<i class="bi bi-pencil"></i> Редактировать', ['update', 'id' => $model->id], [
                                'class' => 'btn btn-primary'
                            ]) ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Дополнительная информация -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle-fill"></i> Дополнительная информация
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-2">
                                <strong>Дата добавления:</strong> 
                                <?= $model->created_at ? date('d.m.Y', $model->created_at) : 'Не указано' ?>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2">
                                <strong>Последнее обновление:</strong> 
                                <?= $model->updated_at ? date('d.m.Y', $model->updated_at) : 'Не указано' ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.book-public-view .card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.book-public-view .card:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    transition: box-shadow 0.15s ease-in-out;
}

.book-public-view .display-4 {
    color: #212529;
    font-weight: 600;
}

.book-public-view .text-muted {
    color: #6c757d !important;
}

.book-public-view .fs-5 {
    font-size: 1.1rem !important;
}

.book-public-view .lh-lg {
    line-height: 1.6;
}
</style>
