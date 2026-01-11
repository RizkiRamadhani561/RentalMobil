<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PaymentsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'rental_id' => 1,
                'payment_date' => '2025-01-10',
                'amount' => 350000,
                'payment_method' => 'cash',
                'reference_number' => 'PAY001'
            ],
            [
                'rental_id' => 2,
                'payment_date' => '2025-01-15',
                'amount' => 300000,
                'payment_method' => 'transfer',
                'reference_number' => 'PAY002'
            ],
            [
                'rental_id' => 3,
                'payment_date' => '2025-01-20',
                'amount' => 330000,
                'payment_method' => 'cash',
                'reference_number' => 'PAY003'
            ]
        ];

        $this->db->table('payments')->insertBatch($data);
    }
}
