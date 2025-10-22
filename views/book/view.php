<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Book */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Книги', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (!Yii::$app->user->isGuest): ?>
        <p>
            <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Вы уверены, что хотите удалить эту книгу?',
                    'method' => 'post',
                ],
            ]) ?>
        </p>
    <?php endif; ?>

    <?= \yii\widgets\DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'title',
            'year_of_release',
            'description:ntext',
            'isbn',
            [
                'attribute' => 'photo',
                'format' => 'raw',
                'value' => $model->photo ? 
                    Html::img(Yii::getAlias('@web/uploads/books/') . $model->photo, [
                        'alt' => 'Фото книги',
                        'style' => 'max-width: 300px; max-height: 300px; border: 1px solid #ddd; border-radius: 4px;'
                    ]) : 
                    'Фото не загружено'
            ],
            'authorsString',
            'created_at:datetime',
            'updated_at:datetime',
        ],
    ]) ?>

</div>
