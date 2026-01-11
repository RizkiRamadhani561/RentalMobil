<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CarsSeeder extends Seeder
{
    public function run()
    {
         $data = [
            [
                'plate_number' => 'B 1234 CD',
                'brand' => 'Toyota',
                'model' => 'Avanza',
                'year' => 2019,
                'daily_rate' => 350000,
                'status' => 'available'
            ],
            [
                'plate_number' => 'B 9876 EF',
                'brand' => 'Honda',
                'model' => 'Brio',
                'year' => 2020,
                'daily_rate' => 300000,
                'status' => 'rented'
            ],
            [
                'plate_number' => 'B 5678 GH',
                'brand' => 'Suzuki',
                'model' => 'Ertiga',
                'year' => 2018,
                'daily_rate' => 330000,
                'status' => 'maintenance'
            ]
        ];

        $this->db->table('cars')->insertBatch($data);
    }
}
