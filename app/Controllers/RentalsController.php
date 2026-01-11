<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class RentalsController extends BaseController
{
    public function index()
    {
       $RentalsModel = new \App\Models\RentalsModel();
       $keyword = $this->request->getGet('keyword');
       $data = [
            'title' => 'Data Rentals',
            'rentals' =>  $RentalsModel->getRentals(10, 'rentals', $keyword),
            'pager' => $RentalsModel->pager,
            'perPage' => 10,
            'keyword' => $keyword,
        ];
          return view('rentals/index', $data); //mengirimkan data ke folder rentals/index.php
    }

    public function create ()
    {
        $CustomersModel = new \App\Models\CustomersModel();
        $DriversModel   = new \App\Models\DriversModel();

        return view('rentals/create', [
        'customers' => $CustomersModel->findAll(),
        'drivers'   => $DriversModel->where('status', 'available')->findAll()
    ]);
    }

    public function insert()
    {
    
        $RentalsModel = new \App\Models\RentalsModel();

        $useDriver = $this->request->getPost('use_driver');
        $driverId  = $this->request->getPost('driver_id');

        if ($useDriver == 0) {
            $driverId = null;
        }

        // --- VALIDASI TANGGAL DULU ---
        $start = new \DateTime($this->request->getPost('start_date'));
        $end   = new \DateTime($this->request->getPost('end_date'));

        if ($end < $start) {
            return redirect()->back()->with('error', 'Tanggal selesai tidak boleh lebih dulu dari tanggal mulai');
        }

        // --- INSERT SETELAH VALIDASI ---
        $RentalsModel->insert([
            'rental_code' => 'RNT' . time() . rand(100, 999),
            'customer_id' => $this->request->getPost('customer_id'),
            'driver_id'   => $driverId,
            'start_date'  => $this->request->getPost('start_date'),
            'end_date'    => $this->request->getPost('end_date'),
            'status'      => 'pending',
            'total_cost'  => 0
        ]);

        // --- AMBIL ID RENTAL ---
        $rentalId = $RentalsModel->getInsertID();

        // --- KE DETAIL ---
        return redirect()->to('rentals/detail/' . $rentalId);
    }

    public function detail($id)
    {
        $RentalsModel    = new \App\Models\RentalsModel();
        $RentalCarsModel = new \App\Models\RentalCarsModel();

        $rental = $RentalsModel->getRentalDetail($id);

        // jika tidak ditemukan → balik ke index
        if (!$rental) {
            return redirect()->to('/rentals')->with('error', 'Data rental tidak ditemukan!');
        }

        $start = new \DateTime($rental['start_date']);
        $end   = new \DateTime($rental['end_date']);
        $days  = $start->diff($end)->days + 1;

        $rentalCars = $RentalCarsModel->getRentalCarsByRental($id);

        // sisipkan days ke tiap mobil
        foreach ($rentalCars as &$car) {
            $car['days'] = $days;
        }

        $data = [
            'rental'     => $rental,
            'rentalCars' => $rentalCars,
        ];

        return view('rentals/detail', $data);
    }

    public function edit($id)
    {
        $RentalsModel = new \App\Models\RentalsModel();
        $CustomersModel = new \App\Models\CustomersModel();
        $DriversModel   = new \App\Models\DriversModel();

        $data = [
            'title' => 'Edit Rental',
            'rental' => $RentalsModel->find($id),
            'customers' => $CustomersModel->findAll(),
            'drivers'   => $DriversModel->findAll(),
        ];

        return view('rentals/edit', $data);
    }

    public function update($id)
    {
        $RentalsModel = new \App\Models\RentalsModel();
        $useDriver = $this->request->getPost('use_driver');
        $driverId  = $this->request->getPost('driver_id');

        if ($useDriver == 0) $driverId = null;

        $RentalsModel->update($id, [
            'customer_id' => $this->request->getPost('customer_id'),
            'driver_id'   => $driverId,
            'start_date'  => $this->request->getPost('start_date'),
            'end_date'    => $this->request->getPost('end_date'),
            'status'      => $this->request->getPost('status'),
            'total_cost'  => $this->request->getPost('total_cost')
        ]);

        return redirect()->to('/rentals/detail/' . $id)->with('success', 'Data Rental berhasil diedit');
    }

    public function delete($id)
    {
        $RentalsModel = new \App\Models\RentalsModel();

        // cek data dulu
        $rental = $RentalsModel->find($id);

        if (!$rental) {
            throw PageNotFoundException::forPageNotFound('Data Rental tidak ditemukan');
        }

        // baru delete
        $RentalsModel->delete($id);
        return redirect()->to('/rentals')->with('success', 'Data Rental berhasil dihapus');
    }

    public function start($id)
    {
        {
            $RentalsModel    = new \App\Models\RentalsModel();
            $RentalCarsModel = new \App\Models\RentalCarsModel();
            $CarsModel       = new \App\Models\CarsModel();
            $DriversModel    = new \App\Models\DriversModel();

            // ambil rental
            $rental = $RentalsModel->find($id);

            // cek apakah ada mobil
            $cars = $RentalCarsModel->where('rental_id', $id)->findAll();
            if (empty($cars)) {
                return redirect()->back()->with('error', 'Tambah mobil dulu!');
            }

            // mobil → rented
            foreach ($cars as $car) {
                $CarsModel->update($car['car_id'], ['status' => 'rented']);
            }

            // driver → on_duty (kalau ada)
            if (!empty($rental['driver_id'])) {
                $DriversModel->update($rental['driver_id'], ['status' => 'on duty']);
            }

            // rental → ongoing
            $RentalsModel->update($id, ['status' => 'ongoing']);

            return redirect()->to('/rentals/detail/' . $id)
                ->with('success', 'Rental dimulai');
        }
    }

    public function finish($id)
    {
        $RentalsModel = new \App\Models\RentalsModel();
        $RentalCarsModel = new \App\Models\RentalCarsModel();
        $CarsModel = new \App\Models\CarsModel();

        $cars = $RentalCarsModel->where('rental_id', $id)->findAll();

        // Kembalikan status mobil
        foreach ($cars as $car) {
            $CarsModel->update($car['car_id'], ['status' => 'available']);
        }

        $RentalsModel->update($id, ['status' => 'completed']);

        return redirect()->back()->with('success', 'Rental diselesaikan');
    }

    public function complete($id)
    {
        $RentalsModel    = new \App\Models\RentalsModel();
        $RentalCarsModel = new \App\Models\RentalCarsModel();
        $CarsModel       = new \App\Models\CarsModel();
        $DriversModel    = new \App\Models\DriversModel();

        // ambil data rental
        $rental = $RentalsModel->find($id);

        // ambil semua mobil di rental ini
        $cars = $RentalCarsModel->where('rental_id', $id)->findAll();

        // mobil -> available
        foreach ($cars as $car) {
            $CarsModel->update($car['car_id'], ['status' => 'available']);
        }

        // driver -> available (kalau ada)
        if (!empty($rental['driver_id'])) {
            $DriversModel->update($rental['driver_id'], ['status' => 'available']);
        }

        // rental -> completed
        $RentalsModel->update($id, ['status' => 'completed']);

        return redirect()->to('/rentals')
            ->with('success', 'Rental selesai, mobil & driver kembali tersedia');
    }

    public function cancel($id)
    {
        $RentalsModel = new \App\Models\RentalsModel();
        $RentalCarsModel = new \App\Models\RentalCarsModel();
        $CarsModel = new \App\Models\CarsModel();

        $cars = $RentalCarsModel->where('rental_id', $id)->findAll();

        // Pastikan mobil kembali available
        foreach ($cars as $car) {
            $CarsModel->update($car['car_id'], ['status' => 'available']);
        }

        $RentalsModel->update($id, ['status' => 'cancelled']);

        return redirect()->back()->with('success', 'Rental dibatalkan');
    }


}
