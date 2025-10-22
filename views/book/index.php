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
        'pager' => [
            'class' => 'yii\bootstrap5\LinkPager',
            'options' => ['class' => 'pagination justify-content-center'],
        ],
        'columns' => [
            'title',
            'year_of_release',
            'isbn',
            [
                'attribute' => 'authorsString',
                'label' => 'Автор',
                'filter' => Html::activeTextInput($searchModel, 'authorName', [
                    'class' => 'form-control',
                    'placeholder' => 'Поиск по автору...'
                ]),
            ],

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
                                'confirm' => 'Вы уверены, что хотите удалить эту книгу?',
                                'method' => 'post',
                            ],
                        ]);
                    },
                ],
            ],
        ],
    ]); ?>


</div>
