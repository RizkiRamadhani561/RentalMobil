<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table            = 'payments';
    protected $primaryKey       = 'payment_id';
    protected $useAutoIncrement = true;
    //protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'rental_id',
        'payment_date',
        'amount',
        'payment_method',
        'reference_number'
    ];

    // Dates
    protected $useTimestamps = true;

    public function getPayments()
    {
        return $this->select('Buku.*,kategori.nama_kategori')
            ->join('kategori','kategori.id = buku.id_kategori')
            ->findAll();
    }
}
