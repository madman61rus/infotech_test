<?php

use yii\db\Migration;

class m251022_000006_seed_users_table extends Migration
{
    public function safeUp()
    {
        $this->insert('users', [
            'id' => 0,
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password_hash' => Yii::$app->security->generatePasswordHash('admin'),
            'auth_key' => 'test0key',
            'access_token' => '0-token',
            'status' => 10,
            'created_at' => time(),
            'updated_at' => time(),
        ]);

        $this->insert('users', [
            'id' => 100,
            'username' => 'admin2',
            'email' => 'admin2@example.com',
            'password_hash' => Yii::$app->security->generatePasswordHash('admin'),
            'auth_key' => 'test100key',
            'access_token' => '100-token',
            'status' => 10,
            'created_at' => time(),
            'updated_at' => time(),
        ]);

        $this->insert('users', [
            'id' => 101,
            'username' => 'demo',
            'email' => 'demo@example.com',
            'password_hash' => Yii::$app->security->generatePasswordHash('demo'),
            'auth_key' => 'test101key',
            'access_token' => '101-token',
            'status' => 10,
            'created_at' => time(),
            'updated_at' => time(),
        ]);
    }

    public function safeDown()
    {
        $this->delete('users', ['id' => [0, 100, 101]]);
    }
}
