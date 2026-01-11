<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Drivers extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'driver_id'=> [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true
            ],
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => 100
            ],
            'phone' => [
                'type' => 'VARCHAR',
                'constraint' => 100
            ],
            'license_number' => [
                'type' => 'CHAR',
                'constraint' => 12,
                'null' => false,
                'unique' => true
            ],
            'status' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'default' => 'active'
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

        $this->forge->addKey('driver_id', true);
        $this->forge->createTable('drivers');
    }

    public function down()
    {
        $this->forge->dropTable('drivers');
    }
}

