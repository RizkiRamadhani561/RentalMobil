<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class PaymentsController extends BaseController
{
    public function index()
    {
        $ref = 'RENT-' . date('Ymd') . '-' . random_int(1000,9999);

    }
}
