<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%book}}`.
 */
class m241126_000003_create_book_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp(): void
    {
        $this->createTable('{{%book}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(255)->notNull(),
            'year' => $this->integer()->notNull(),
            'description' => $this->text(),
            'isbn' => $this->string(20)->notNull()->unique(),
            'cover_image' => $this->string(255),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex(
            'idx-book-title',
            '{{%book}}',
            'title'
        );

        $this->createIndex(
            'idx-book-year',
            '{{%book}}',
            'year'
        );

        $this->createIndex(
            'idx-book-isbn',
            '{{%book}}',
            'isbn'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown(): void
    {
        $this->dropIndex('idx-book-isbn', '{{%book}}');
        $this->dropIndex('idx-book-year', '{{%book}}');
        $this->dropIndex('idx-book-title', '{{%book}}');
        $this->dropTable('{{%book}}');
    }
}

