<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%subscriptions}}`.
 */
class m251022_144553_create_subscriptions_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%subscriptions}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->null()->comment('ID пользователя (null для гостей)'),
            'phone' => $this->string(20)->notNull()->comment('Номер телефона'),
            'author_id' => $this->integer()->notNull()->comment('ID автора'),
            'created_at' => $this->integer()->notNull()->comment('Дата создания'),
            'updated_at' => $this->integer()->notNull()->comment('Дата обновления'),
        ]);

        // Индексы
        $this->createIndex('idx-subscriptions-user_id', '{{%subscriptions}}', 'user_id');
        $this->createIndex('idx-subscriptions-author_id', '{{%subscriptions}}', 'author_id');
        $this->createIndex('idx-subscriptions-phone', '{{%subscriptions}}', 'phone');

        // Внешние ключи
        $this->addForeignKey(
            'fk-subscriptions-user_id',
            '{{%subscriptions}}',
            'user_id',
            '{{%users}}',
            'id',
            'SET NULL'
        );

        $this->addForeignKey(
            'fk-subscriptions-author_id',
            '{{%subscriptions}}',
            'author_id',
            '{{%authors}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-subscriptions-user_id', '{{%subscriptions}}');
        $this->dropForeignKey('fk-subscriptions-author_id', '{{%subscriptions}}');
        $this->dropTable('{{%subscriptions}}');
    }
}
