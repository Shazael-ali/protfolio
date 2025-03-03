<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%project_image}}`.
 */
class m240909_062152_create_project_image_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%project_image}}', [
            'id' => $this->primaryKey(),
            'project_id' => $this->integer()->notNull(),
            'file_id' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(
        'fk_project_image_project_id',
        '{{%project_image}}',
        'project_id',
        '{{%project}}',
        'id',
        'CASCADE',
        'CASCADE'
        );
          $this->addForeignKey(
          'fk_project_image_file_id',
          '{{%project_image}}',
          'file_id',
          '{{%file}}',
          'id',
          'CASCADE',
          'CASCADE'
          );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%project_image}}');
    }
}
