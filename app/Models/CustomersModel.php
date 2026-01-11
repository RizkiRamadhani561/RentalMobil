<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomersModel extends Model
{
    protected $table            = 'customers';
    protected $primaryKey       = 'customer_id';
    protected $useAutoIncrement = true;
    //protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'name',
        'phone',
        'email',
        'license_number',
        'address'
    ];

    // Dates
    protected $useTimestamps = true;
 
    public function getCustomers($perPage, $group, $keyword = null)
    {
        $builder = $this->select('customers.*');
        
        if(!empty($keyword)) {
            $builder = $builder->groupStart()
                ->like('customers.name', $keyword)
                ->orLike('customers.phone', $keyword)
                ->orLike('customers.email', $keyword)
                ->orLike('customers.license_number', $keyword)
                ->orLike('customers.address', $keyword)
                ->groupEnd();
        }

        return $builder->paginate($perPage, $group);
    }
}
