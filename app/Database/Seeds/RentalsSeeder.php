<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RentalsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'rental_code' => 'RNT' . time() . rand(100, 999),
                'customer_id' => 1,
                'driver_id' => 1,
                'start_date' => '2025-01-10',
                'end_date' => '2025-01-12',
                'status' => 'completed',
                'total_cost' => 700000
            ],
            [
                'rental_code' => 'RNT' . time() . rand(100, 999),
                'customer_id' => 2,
                'driver_id' => null,
                'start_date' => '2025-01-15',
                'end_date' => '2025-01-17',
                'status' => 'ongoing',
                'total_cost' => 600000
            ],
            [
                'rental_code' => 'RNT' . time() . rand(100, 999),
                'customer_id' => 3,
                'driver_id' => 2,
                'start_date' => '2025-01-20',
                'end_date' => '2025-01-21',
                'status' => 'pending',
                'total_cost' => 350000
            ],
        ];

        $this->db->table('rentals')->insertBatch($data);
    }
}
