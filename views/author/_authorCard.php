<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\Author */
?>

<div class="card h-100">
    <div class="card-body d-flex flex-column">
        <div class="text-center mb-3">
            <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" 
                 style="width: 80px; height: 80px; font-size: 2rem; color: white;">
                <i class="bi bi-person"></i>
            </div>
        </div>
        
        <h5 class="card-title text-center"><?= Html::encode($model->getFullName()) ?></h5>
        
        <div class="card-text">
            <div class="row text-muted small">
                <div class="col-6">
                    <strong>Имя:</strong><br>
                    <?= Html::encode($model->name) ?>
                </div>
                <div class="col-6">
                    <strong>Фамилия:</strong><br>
                    <?= Html::encode($model->lastname) ?>
                </div>
            </div>
            
            <?php if ($model->surname): ?>
                <div class="mt-2 text-muted small">
                    <strong>Отчество:</strong><br>
                    <?= Html::encode($model->surname) ?>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="mt-auto">
            <div class="d-grid">
                <?= Html::a('Подробнее', ['view', 'id' => $model->id], [
                    'class' => 'btn btn-outline-primary'
                ]) ?>
            </div>
        </div>
    </div>
</div>
