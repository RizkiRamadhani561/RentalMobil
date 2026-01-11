<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DriversSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name' => 'Rahmat Wijaya',
                'phone' => '081277788899',
                'license_number' => '123456789001',
                'status' => 'available'
            ],
            [
                'name' => 'Dedi Gunawan',
                'phone' => '081211223344',
                'license_number' => '123456789002',
                'status' => 'on duty'
            ],
            [
                'name' => 'Hendra Saputra',
                'phone' => '081244455566',
                'license_number' => '123456789003',
                'status' => 'inactive'
            ],
        ];

        $this->db->table('drivers')->insertBatch($data);
    }
}
