<?php

use yii\helpers\Html;
use yii\grid\GridView;
use app\helpers\EmptyStateHelper;

/* @var $this yii\web\View */
/* @var $searchModel app\models\AuthorSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Авторы';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="author-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить автора', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'emptyText' => EmptyStateHelper::authors(),
        'emptyTextOptions' => ['encode' => false],
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'name',
            'lastname',
            'surname',
            'fullName',

            [
                'class' => 'yii\\grid\\ActionColumn',
                'contentOptions' => ['style' => 'white-space: nowrap; width: 1%;'],
                'template' => '{view} {update} {delete}',
                'buttons' => [
                    'view' => function ($url, $model, $key) {
                        return Html::a('<i class="bi bi-eye"></i>', $url, [
                            'class' => 'btn btn-sm btn-outline-primary p-2 me-1',
                            'style' => 'width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;',
                            'title' => 'Просмотр',
                        ]);
                    },
                    'update' => function ($url, $model, $key) {
                        return Html::a('<i class="bi bi-pencil"></i>', $url, [
                            'class' => 'btn btn-sm btn-outline-secondary p-2 me-1',
                            'style' => 'width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;',
                            'title' => 'Редактировать',
                        ]);
                    },
                    'delete' => function ($url, $model, $key) {
                        return Html::a('<i class="bi bi-trash"></i>', $url, [
                            'class' => 'btn btn-sm btn-outline-danger p-2',
                            'style' => 'width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;',
                            'title' => 'Удалить',
                            'data' => [
                                'confirm' => 'Вы уверены, что хотите удалить этого автора?',
                                'method' => 'post',
                            ],
                        ]);
                    },
                ],
            ],
        ],
        'pager' => [
            'class' => 'yii\bootstrap5\LinkPager',
        ],
    ]); ?>


</div>
