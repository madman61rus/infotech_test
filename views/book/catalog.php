<?php

use yii\helpers\Html;
use yii\widgets\ListView;
use app\helpers\EmptyStateHelper;

/* @var $this yii\web\View */
/* @var $searchModel app\models\BookSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Каталог книг';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="book-catalog">
    <h1><?= Html::encode($this->title) ?></h1>

    <!-- Поиск и сортировка -->
    <div class="row mb-4">
        <div class="col-md-8">
            <?= $this->render('_search', ['model' => $searchModel]); ?>
        </div>
        <div class="col-md-4">
            <div class="d-flex justify-content-end">
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="sortDropdown" data-bs-toggle="dropdown">
                        Сортировка
                    </button>
                    <ul class="dropdown-menu">
                        <?php 
                        $currentParams = Yii::$app->request->queryParams;
                        unset($currentParams['page']); // Убираем параметр страницы
                        ?>
                        <li><a class="dropdown-item" href="?<?= http_build_query(array_merge($currentParams, ['sort' => 'title'])) ?>">По названию (А-Я)</a></li>
                        <li><a class="dropdown-item" href="?<?= http_build_query(array_merge($currentParams, ['sort' => '-title'])) ?>">По названию (Я-А)</a></li>
                        <li><a class="dropdown-item" href="?<?= http_build_query(array_merge($currentParams, ['sort' => 'year_of_release'])) ?>">По году (старые)</a></li>
                        <li><a class="dropdown-item" href="?<?= http_build_query(array_merge($currentParams, ['sort' => '-year_of_release'])) ?>">По году (новые)</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Карточки книг -->
    <?= ListView::widget([
        'dataProvider' => $dataProvider,
        'itemView' => '_bookCard',
        'layout' => '<div class="row">{items}</div><div class="d-flex justify-content-center mt-4">{pager}</div>',
        'emptyText' => EmptyStateHelper::books(),
        'emptyTextOptions' => ['encode' => false],
        'itemOptions' => [
            'class' => 'col-lg-3 col-md-4 col-sm-6 mb-4'
        ],
    ]); ?>

</div>

<style>
.book-card {
    height: 100%;
    transition: transform 0.2s ease-in-out;
}

.book-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.book-image {
    height: 200px;
    object-fit: cover;
    width: 100%;
}

.book-title {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.book-authors {
    color: #6c757d;
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
}

.book-year {
    color: #6c757d;
    font-size: 0.85rem;
}

.book-description {
    font-size: 0.9rem;
    color: #495057;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
