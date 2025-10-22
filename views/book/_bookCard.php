<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var $model app\models\Book */
?>

<div class="card book-card h-100">
    <?php if ($model->photo): ?>
        <img src="<?= Url::to('@web/uploads/books/' . $model->photo) ?>" 
             class="card-img-top book-image" 
             alt="<?= Html::encode($model->title) ?>">
    <?php else: ?>
        <div class="book-image bg-light d-flex align-items-center justify-content-center">
            <i class="bi bi-book" style="font-size: 3rem; color: #6c757d;"></i>
        </div>
    <?php endif; ?>
    
    <div class="card-body d-flex flex-column">
        <h5 class="card-title book-title"><?= Html::encode($model->title) ?></h5>
        
        <?php if ($model->authorsString): ?>
            <p class="book-authors">
                <i class="bi bi-person"></i> <?= Html::encode($model->authorsString) ?>
            </p>
        <?php endif; ?>
        
        <?php if ($model->year_of_release): ?>
            <p class="book-year">
                <i class="bi bi-calendar"></i> <?= $model->year_of_release ?> год
            </p>
        <?php endif; ?>
        
        <?php if ($model->description): ?>
            <p class="book-description"><?= Html::encode($model->description) ?></p>
        <?php endif; ?>
        
        <div class="mt-auto">
            <?= Html::a('Подробнее', ['view', 'id' => $model->id], [
                'class' => 'btn btn-primary btn-sm w-100'
            ]) ?>
        </div>
    </div>
</div>
