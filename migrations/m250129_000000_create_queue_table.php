<?php
declare(strict_types=1);

use yii\db\Migration;

/**
 * Class m250129_000000_create_queue_table
 */
class m250129_000000_create_queue_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp(): void
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        // Check if table exists
        $tableSchema = Yii::$app->db->schema->getTableSchema('{{%queue}}');
        if ($tableSchema === null) {
            $this->createTable('{{%queue}}', [
                'id' => $this->primaryKey(),
                'channel' => $this->string()->notNull(),
                'job' => $this->binary()->notNull(),
                'pushed_at' => $this->integer()->notNull(),
                'ttr' => $this->integer()->notNull(),
                'delay' => $this->integer()->defaultValue(0)->notNull(),
                'priority' => $this->integer()->unsigned()->notNull()->defaultValue(1024),
                'reserved_at' => $this->integer(),
                'attempt' => $this->integer(),
                'done_at' => $this->integer(),
            ], $tableOptions);

            $this->createIndex('channel', '{{%queue}}', 'channel');
            $this->createIndex('reserved_at', '{{%queue}}', 'reserved_at');
            $this->createIndex('priority', '{{%queue}}', 'priority');
        }
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown(): void
    {
        $this->dropTable('{{%queue}}');
    }
}
