<?php

use yii\db\Migration;

/**
 * Handles the creation of table `teachers`.
 */
class m260120_160000_create_teachers extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function up()
    {
        $this->createTable('teachers', [
            'id' => $this->primaryKey(),
            'last_name' => $this->string(100)->notNull(),
            'first_name' => $this->string(100)->notNull(),
            'specialty' => $this->string(200)->notNull(),
            'experience' => $this->integer()->defaultValue(0),
            'birth_date' => $this->date()->notNull(),
            'email' => $this->string(255)->notNull()->unique(),
            'salary' => $this->decimal(10, 2)->defaultValue(0.00),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function down()
    {
        $this->dropTable('teachers');
    }
}
