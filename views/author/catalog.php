<?php

use yii\helpers\Html;
use yii\widgets\ListView;
use yii\widgets\LinkPager;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel app\models\AuthorSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Каталог авторов';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="author-catalog">
    <h1><?= Html::encode($this->title) ?></h1>

    <!-- Поиск и сортировка -->
    <div class="row mb-4">
        <div class="col-md-8">
            <?= $this->render('_search', ['model' => $searchModel]) ?>
        </div>
        <div class="col-md-4">
            <div class="dropdown" style="margin-top: 24px;">
                <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    Сортировка
                </button>
                <ul class="dropdown-menu">
                    <?php
                    $currentParams = Yii::$app->request->queryParams;
                    unset($currentParams['page']); // Убираем параметр страницы
                    ?>
                    <li><a class="dropdown-item" href="?<?= http_build_query(array_merge($currentParams, ['sort' => 'lastname'])) ?>">По фамилии (А-Я)</a></li>
                    <li><a class="dropdown-item" href="?<?= http_build_query(array_merge($currentParams, ['sort' => '-lastname'])) ?>">По фамилии (Я-А)</a></li>
                    <li><a class="dropdown-item" href="?<?= http_build_query(array_merge($currentParams, ['sort' => 'name'])) ?>">По имени (А-Я)</a></li>
                    <li><a class="dropdown-item" href="?<?= http_build_query(array_merge($currentParams, ['sort' => '-name'])) ?>">По имени (Я-А)</a></li>
                </ul>
            </div>
        </div>
    </div>

    <?= ListView::widget([
        'dataProvider' => $dataProvider,
        'itemView' => '_authorCard',
        'layout' => '<div class="row">{items}</div><div class="row"><div class="col-12">{pager}</div></div>',
        'itemOptions' => [
            'class' => 'col-md-3 mb-4'
        ],
        'pager' => [
            'class' => LinkPager::class,
            'options' => ['class' => 'pagination justify-content-center'],
        ],
    ]) ?>

</div>
