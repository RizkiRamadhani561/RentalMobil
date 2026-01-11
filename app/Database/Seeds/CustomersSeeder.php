<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CustomersSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name' => 'Andi Pratama',
                'phone' => '081234567890',
                'email' => 'andi@example.com',
                'license_number' => '210111111101',
                'address' => 'Jl. Mawar No 10'
            ],
            [
                'name' => 'Budi Santoso',
                'phone' => '081298765432',
                'email' => 'budi@example.com',
                'license_number' => '210111111102',
                'address' => 'Jl. Melati No 22'
            ],
            [
                'name' => 'Siti Rahayu',
                'phone' => '081355544433',
                'email' => 'siti@example.com',
                'license_number' => '210111111103',
                'address' => 'Jl. Kenanga No 5'
            ]
        ];

        $this->db->table('customers')->insertBatch($data);
    }
}
