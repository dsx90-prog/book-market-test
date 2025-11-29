<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%author}}`.
 */
class m241126_000002_create_author_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp(): void
    {
        $this->createTable('{{%author}}', [
            'id' => $this->primaryKey(),
            'full_name' => $this->string(255)->notNull(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex(
            'idx-author-full_name',
            '{{%author}}',
            'full_name'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown(): void
    {
        $this->dropIndex('idx-author-full_name', '{{%author}}');
        $this->dropTable('{{%author}}');
    }
}

