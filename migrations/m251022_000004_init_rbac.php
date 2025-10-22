<?php

use yii\db\Migration;
use yii\rbac\PhpManager;

class m251022_000004_init_rbac extends Migration
{
    public function safeUp()
    {
        $auth = new PhpManager();
        $auth->init();

        // Создаем роли
        $adminRole = $auth->createRole('admin');
        $adminRole->description = 'Администратор';
        $auth->add($adminRole);

        $userRole = $auth->createRole('user');
        $userRole->description = 'Пользователь';
        $auth->add($userRole);

        // Назначаем роли пользователям
        $auth->assign($adminRole, 0);  // Админ с id=0
        $auth->assign($userRole, 101);  // Обычный пользователь с id=101
    }

    public function safeDown()
    {
        $auth = new PhpManager();
        $auth->init();
        
        $auth->removeAll();
    }
}
