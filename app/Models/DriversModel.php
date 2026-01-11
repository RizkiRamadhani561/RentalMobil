<?php

namespace App\Models;

use CodeIgniter\Model;

class DriversModel extends Model
{
    protected $table            = 'drivers';
    protected $primaryKey       = 'driver_id';
    protected $useAutoIncrement = true;
    //protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'name',
        'phone',
        'license_number',
        'status'
    ];

    // Dates
    protected $useTimestamps = true;

    public function getDrivers($perPage, $group, $keyword = null)
    {
        $builder = $this->select('drivers.*');
        
        if(!empty($keyword)) {
            $builder = $builder->groupStart()
                ->like('drivers.name', $keyword)
                ->orLike('drivers.phone', $keyword)
                ->orLike('drivers.license_number', $keyword)
                ->orLike('drivers.status', $keyword)
                ->groupEnd();
        }

        return $builder->paginate($perPage, $group);
    }
}
