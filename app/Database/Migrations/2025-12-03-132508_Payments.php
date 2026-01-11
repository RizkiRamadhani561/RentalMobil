<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Payments extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'payment_id'=> [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true
            ],
            'rental_id' => [
                'type' => 'INT',
                'unsigned' => true
            ],
            'payment_date' => [
                'type' => 'DATE'
            ],
            'amount' => [
                'type' => 'DECIMAL',
                'constraint' => '12,2'
            ],
            'payment_method' => [
                'type' => 'VARCHAR',
                'constraint' => 50
            ],
            'reference_number' => [
                'type' => 'VARCHAR',
                'constraint' => 30,
                'null' => false,
                'unique' => true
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

        $this->forge->addKey('payment_id', true);
        $this->forge->addForeignKey('rental_id', 'rentals', 'rental_id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('payments');
    }

    public function down()
    {
        $this->forge->dropTable('payments');
    }
}