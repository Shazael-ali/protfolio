<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%testimonial}}`.
 */
class m240909_063512_create_testimonial_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%testimonial}}', [
            'id' => $this->primaryKey(),
            'project_id' => $this->integer()->notNull(),
            'customer_image_id' => $this->integer()->notNull(),
            'title' => $this->String()->notNull(),
            'customer_name' => $this->string()->notNull(),
            'review' => $this->text()->notNull(),
            'rating' => $this->integer()->notNull(),
        ]);


        $this->addForeignKey(
            'fk_testimonial_customer_image_id',
            '{{%testimonial}}',
            'customer_image_id',
            '{{%file}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk_testimonial_project_id',
            '{{%testimonial}}',
            'project_id',
            '{{%project}}',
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
        $this->dropTable('{{%testimonial}}');
    }
}
