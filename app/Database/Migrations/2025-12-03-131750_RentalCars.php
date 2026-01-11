<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RentalCars extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'rental_car_id'=> [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true
            ],
            'rental_id' => [
                'type' => 'INT',
                'unsigned' => true
            ],
            'car_id' => [
                'type' => 'INT',
                'unsigned' => true
            ],
            'daily_rate' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2'
            ],
            'note' => [
                'type' => 'TEXT',
                'null' => true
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

        $this->forge->addKey('rental_car_id', true);

        $this->forge->addForeignKey('rental_id', 'rentals', 'rental_id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('car_id', 'cars', 'car_id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('rental_cars');
    }

    public function down()
    {
        $this->forge->dropTable('rental_cars');
    }
}
