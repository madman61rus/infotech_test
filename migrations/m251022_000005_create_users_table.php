<?php

use yii\db\Migration;

class m251022_000005_create_users_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('users', [
            'id' => $this->primaryKey(),
            'username' => $this->string()->notNull()->unique(),
            'email' => $this->string()->notNull()->unique(),
            'password_hash' => $this->string()->notNull(),
            'auth_key' => $this->string(32)->notNull(),
            'access_token' => $this->string(32)->notNull(),
            'status' => $this->smallInteger()->notNull()->defaultValue(10), // 10 = active, 0 = inactive
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'deleted_at' => $this->integer()->null(),
        ]);

        $this->createIndex('idx-users-username', 'users', 'username');
        $this->createIndex('idx-users-email', 'users', 'email');
        $this->createIndex('idx-users-status', 'users', 'status');
    }

    public function safeDown()
    {
        $this->dropIndex('idx-users-status', 'users');
        $this->dropIndex('idx-users-email', 'users');
        $this->dropIndex('idx-users-username', 'users');
        $this->dropTable('users');
    }
}
