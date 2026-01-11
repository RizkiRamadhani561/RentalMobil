<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddImageToCars extends Migration
{
    public function up()
    {
        $this->forge->addColumn('cars', [
            'image' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'status'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('cars', 'image');
    }
}
