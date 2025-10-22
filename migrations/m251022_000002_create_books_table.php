<?php

use yii\db\Migration;

class m251022_000002_create_books_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('books', [
            'id' => $this->primaryKey(),
            'title' => $this->string()->notNull(),
            'year_of_release' => $this->integer(),
            'description' => $this->text(),
            'isbn' => $this->string(32),
            'photo' => $this->string(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'deleted_at' => $this->integer()->null(),
        ]);

        $this->createIndex('idx-books-isbn', 'books', 'isbn', true);
    }

    public function safeDown()
    {
        $this->dropIndex('idx-books-isbn', 'books');
        $this->dropTable('books');
    }
}


