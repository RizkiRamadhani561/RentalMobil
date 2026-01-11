<?php

namespace App\Models;

use CodeIgniter\Model;

class RentalsModel extends Model
{
    protected $table            = 'rentals';
    protected $primaryKey       = 'rental_id';
    protected $useAutoIncrement = true;
    //protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'rental_code',
        'customer_id',
        'driver_id',
        'start_date',
        'end_date',
        'status',
        'total_cost'
    ];

    // Dates
    protected $useTimestamps = true;

    public function getRentals($perPage, $group, $keyword = null)
    {
        $builder = $this->select('rentals.*, customers.name AS customer_name, drivers.name AS driver_name')
            ->join('customers', 'customers.customer_id = rentals.customer_id')
            ->join('drivers', 'drivers.driver_id = rentals.driver_id', 'left');

        if(!empty($keyword)) {
            $builder = $builder->groupStart()
                ->like('rentals.rental_code', $keyword)
                ->orLike('customers.name', $keyword)
                ->orLike('rentals.status', $keyword)
                ->groupEnd();
        }

        return $builder->paginate($perPage, $group);
    }

    public function getRentalDetail($id)
    {
        return $this->select('
                rentals.*,
                customers.name AS customer_name,
                drivers.name AS driver_name
            ')
            ->join('customers', 'customers.customer_id = rentals.customer_id')
            ->join('drivers', 'drivers.driver_id = rentals.driver_id', 'left')
            ->where('rentals.rental_id', $id)
            ->first();
    }

    public function calculateTotalCost($rentalId)
    {
        // ambil tanggal sewa
        $rental = $this->find($rentalId);

        $start = new \DateTime($rental['start_date']);
        $end   = new \DateTime($rental['end_date']);
        $days  = $start->diff($end)->days + 1; // inclusive

        // ambil total harga harian mobil
        $db = \Config\Database::connect();
        $totalDaily = $db->table('rental_cars')
            ->selectSum('daily_rate')
            ->where('rental_id', $rentalId)
            ->get()
            ->getRow()
            ->daily_rate;

        $total = $days * ($totalDaily ?? 0);

        // update ke tabel rentals
        $this->update($rentalId, [
            'total_cost' => $total
        ]);

        return $total;
    }
}
