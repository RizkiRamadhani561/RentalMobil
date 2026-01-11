<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RentalCarsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'rental_id' => 1,
                'car_id' => 1,
                'daily_rate' => 350000,
                'note' => 'Unit bersih'
            ],
            [
                'rental_id' => 2,
                'car_id' => 2,
                'daily_rate' => 300000,
                'note' => null
            ],
            [
                'rental_id' => 3,
                'car_id' => 3,
                'daily_rate' => 330000,
                'note' => 'Kondisi bagus'
            ]
        ];

        $this->db->table('rental_cars')->insertBatch($data);
    }
}
