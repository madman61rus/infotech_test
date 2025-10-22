<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\User */

$this->title = 'Пользователь: ' . $model->username;
$this->params['breadcrumbs'][] = ['label' => 'Пользователи', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= \yii\widgets\DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'username',
            'email',
            [
                'label' => 'Статус',
                'value' => $model->getStatusLabel(),
            ],
            [
                'label' => 'Роль',
                'value' => Yii::$app->authManager->checkAccess($model->id, 'admin') ? 'Администратор' : 'Пользователь',
            ],
            'auth_key',
            'access_token',
            'created_at:datetime',
            'updated_at:datetime',
        ],
    ]) ?>

</div>
