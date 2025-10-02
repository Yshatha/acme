<?php

use yii\db\Migration;

class m251001_174133_create_table_country extends Migration
{
    /**
     * {@inheritdoc}
     */
    // public function safeUp()
    // {

    // }

    // /**
    //  * {@inheritdoc}
    //  */
    // public function safeDown()
    // {
    //     echo "m251001_174133_create_table_country cannot be reverted.\n";

    //     return false;
    // }

    
    // Use up()/down() to run migration code without a transaction.
public function safeUp()
    {
$this-> createTable('country', [
'id'=> $this->primaryKey()->unsigned(),
'code'=>$this->string(2)->unique(),
'name'=>$this->string(80),
'phonecode'=>$this->integer(5),
'lat'=>$this->string(45)->notNull(),
'lng'=>$this->string(45)->notNull(),

]);
$this->insert('country', [
    'code'=>'DE',
    'name'=>'Germany',
    'phonecode'=> '49',
    'lat'=> '1111111',
    'lng'=> '2222222',
]
);
    }

   public function safeDown()
    {
        $this->delete('country',[ 'code'=> 'DE']);
       $this->dropTable('country');

        
    }
    
}
