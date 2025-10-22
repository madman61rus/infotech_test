<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\Author */
?>

<div class="author-public-view">
    <div class="row">
        <div class="col-md-4">
            <div class="text-center">
                <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-4" 
                     style="width: 150px; height: 150px; font-size: 4rem; color: white;">
                    <i class="bi bi-person"></i>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <h1 class="display-4"><?= Html::encode($model->getFullName()) ?></h1>
            
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="bi bi-person text-primary"></i> Имя
                            </h5>
                            <p class="card-text"><?= Html::encode($model->name) ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="bi bi-person text-primary"></i> Фамилия
                            </h5>
                            <p class="card-text"><?= Html::encode($model->lastname) ?></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php if ($model->surname): ?>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="bi bi-person text-primary"></i> Отчество
                                </h5>
                                <p class="card-text"><?= Html::encode($model->surname) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="mt-4">
                <?= Html::a('<i class="bi bi-arrow-left-circle"></i> Назад к каталогу', ['catalog'], [
                    'class' => 'btn btn-outline-secondary'
                ]) ?>
            </div>
        </div>
    </div>
</div>
