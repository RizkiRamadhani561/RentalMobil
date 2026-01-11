<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Rentals extends Migration
{
    public function up()
    {
         $this->forge->addField([
            'rental_id'=> [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true
            ],
            'rental_code' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'unique' => true
            ],
            'customer_id' => [
                'type' => 'INT',
                'unsigned' => true
            ],
            'driver_id' => [
                'type' => 'INT',
                'unsigned' => true,
                'null' => true
            ],
            'start_date' => [
                'type' => 'DATE'
            ],
            'end_date' => [
                'type' => 'DATE'
            ],
            'status' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => false,
                'default' => 'pending'
            ],
            'total_cost' => [
                'type' => 'DECIMAL',
                'constraint' => '12,2',
                'null' => false,
                'default' => 0
            ],
            'created_at' => [
                'type'=>'DATETIME',
                'null'=>true
            ],
            'updated_at' => [
                'type'=>'DATETIME',
                'null'=>true
            ]
        ]);

        $this->forge->addKey('rental_id', true);

        // Foreign Keys
        $this->forge->addForeignKey('customer_id', 'customers', 'customer_id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('driver_id', 'drivers', 'driver_id', 'SET NULL', 'CASCADE');

        $this->forge->createTable('rentals');
    }

    public function down()
    {
        $this->forge->dropTable('rentals');
    }
}
