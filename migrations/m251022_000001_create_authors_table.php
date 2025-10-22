<?php

use yii\db\Migration;

class m251022_000001_create_authors_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('authors', [
            'id' => $this->primaryKey(),
            'name' => $this->string()->notNull(),
            'lastname' => $this->string()->notNull(),
            'surname' => $this->string(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'deleted_at' => $this->integer()->null(),
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('authors');
    }
}


