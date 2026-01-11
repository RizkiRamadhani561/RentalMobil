<?php

namespace App\Models;

use CodeIgniter\Model;

class RentalCarsModel extends Model
{
    protected $table            = 'rental_cars';
    protected $primaryKey       = 'rental_car_id';
    protected $useAutoIncrement = true;
    //protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'rental_id',
        'car_id',
        'daily_rate',
        'note'
    ];

    protected $useTimestamps = true;

    public function getRentalCarsByRental($rentalId)
    {
        return $this->select('
                rental_cars.*,
                cars.plate_number,
                cars.brand,
                cars.model
            ')
            ->join('cars', 'cars.car_id = rental_cars.car_id')
            ->where('rental_cars.rental_id', $rentalId)
            ->findAll();
    }
}
