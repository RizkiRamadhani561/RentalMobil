<?php

namespace App\Models;

use CodeIgniter\Model;

class CarsModel extends Model
{
    protected $table            = 'cars';
    protected $primaryKey       = 'car_id';
    protected $useAutoIncrement = true;
    //protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'plate_number',
        'brand',
        'model',
        'year',
        'daily_rate',
        'status',
        'image'
    ];

    // Dates
    protected $useTimestamps = true;
  
    public function getCars($perPage, $group, $keyword = null)
    {
        $builder = $this->select('cars.*');

        // normalisasi keyword (hapus spasi + uppercase)
        $normalizedKeyword = strtoupper(str_replace(' ', '', $keyword));
        
        if(!empty($keyword)) {
            $builder = $builder->groupStart()
                ->like("REPLACE(UPPER(cars.plate_number), ' ', '')", $normalizedKeyword)
                ->orLike('cars.brand', $keyword)
                ->orLike('cars.model', $keyword)
                ->orLike('cars.year', $keyword)
                ->orLike('cars.daily_rate', $keyword)
                ->orLike('cars.status', $keyword)
                ->groupEnd();
        }

        return $builder->paginate($perPage, $group);
    }
}
