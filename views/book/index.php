<?php

use yii\helpers\Html;
use yii\grid\GridView;
use app\helpers\EmptyStateHelper;

/* @var $this yii\web\View */
/* @var $searchModel app\models\BookSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Книги';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить книгу', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'emptyText' => EmptyStateHelper::books(),
        'emptyTextOptions' => ['encode' => false],
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'title',
            'year_of_release',
            'isbn',
            'authorsString',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>


</div>
