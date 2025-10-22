<?php

use yii\helpers\Html;
use yii\grid\GridView;
use app\helpers\EmptyStateHelper;

/* @var $this yii\web\View */
/* @var $users app\models\User[] */

$this->title = 'Пользователи';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <div class="table-responsive">
        <?php if (empty($users)): ?>
            <?= EmptyStateHelper::users() ?>
        <?php else: ?>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Имя пользователя</th>
                    <th>Email</th>
                    <th>Статус</th>
                    <th>Роль</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= Html::encode($user->id) ?></td>
                    <td><?= Html::encode($user->username) ?></td>
                    <td><?= Html::encode($user->email) ?></td>
                    <td>
                        <span class="badge bg-<?= $user->status == 10 ? 'success' : 'secondary' ?>">
                            <?= Html::encode($user->getStatusLabel()) ?>
                        </span>
                    </td>
                    <td>
                        <?php if (Yii::$app->authManager->checkAccess($user->id, 'admin')): ?>
                            <span class="badge bg-danger">Администратор</span>
                        <?php else: ?>
                            <span class="badge bg-primary">Пользователь</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?= Html::a('Просмотр', ['view', 'id' => $user->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>

</div>
