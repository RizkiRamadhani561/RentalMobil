<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class RentalCarsController extends BaseController
{
    // tampilkan mobil dalam 1 rental
    public function index($rentalId)
    {
        $RentalCarsModel = new \App\Models\RentalCarsModel();
        $RentalsModel    = new \App\Models\RentalsModel();

        $data = [
            'rental'     => $RentalsModel->find($rentalId),
            'rentalCars' => $RentalCarsModel->getRentalCarsByRental($rentalId),
        ];

        return view('rentalcars/index', $data);
    }

    public function create($rentalId)
    {
        $carsModel = new \App\Models\CarsModel();

        return view('rentalcars/create', [
            'rental_id' => $rentalId,
            'cars'      => $carsModel->where('status', 'available')->findAll(),
        ]);
    }

    public function insert()
    {
        $rentalCarsModel = new \App\Models\RentalCarsModel();
        $rentalsModel    = new \App\Models\RentalsModel();
        $carsModel       = new \App\Models\CarsModel();

        $rentalId = $this->request->getPost('rental_id');
        $carId    = $this->request->getPost('car_id');
        $rate     = $this->request->getPost('daily_rate');
        $note     = $this->request->getPost('note');

        // 1️⃣ VALIDASI: cegah mobil dobel di rental yang sama
        $exists = $rentalCarsModel
            ->where('rental_id', $rentalId)
            ->where('car_id', $carId)
            ->first();

        if ($exists) {
            return redirect()->back()
                ->with('error', 'Mobil ini sudah ditambahkan ke rental.');
        }

        // 2️⃣ VALIDASI: double booking antar rental berdasarkan tanggal
        $rental = $rentalsModel->find($rentalId);
        
        $start  = $rental['start_date'];
        $end    = $rental['end_date'];

        $overlap = $rentalCarsModel
            ->select('rental_cars.*')
            ->join('rentals', 'rentals.rental_id = rental_cars.rental_id')
            ->where('rental_cars.car_id', $carId)
            ->where('rentals.status !=', 'completed') // rental aktif yang bentrok aja
            ->where("(
                ('$start' <= rentals.end_date)
                AND
                ('$end' >= rentals.start_date)
            )")
            ->first();

        if ($overlap) {
            return redirect()->back()
                ->with('error', 'Mobil ini sudah dibooking oleh rental lain pada tanggal tersebut.');
        }

        // 3️⃣ SIMPAN ke rental_cars
        $rentalCarsModel->insert([
            'rental_id'  => $rentalId,
            'car_id'     => $carId,
            'daily_rate' => $rate,
            'note'       => $note,
        ]);

        // 4️⃣ UPDATE status mobil → rented
        $carsModel->update($carId, [
            'status' => 'rented'
        ]);

        // 5️⃣ HITUNG ULANG total_cost rental
        $rentalsModel->calculateTotalCost($rentalId);

        // 6️⃣ BALIK ke detail rental
        return redirect()->to('/rentals/detail/' . $rentalId)
            ->with('success', 'Mobil berhasil ditambahkan ke rental');
    }

    public function delete($rentalCarId)
    {
        $rentalCarsModel = new \App\Models\RentalCarsModel();
        $carsModel       = new \App\Models\CarsModel();
        $rentalsModel    = new \App\Models\RentalsModel();

        // ambil data rental_cars
        $rentalCar = $rentalCarsModel->find($rentalCarId);

        if (!$rentalCar) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        $rentalId = $rentalCar['rental_id'];
        $carId    = $rentalCar['car_id'];

        // hapus mobil dari rental
        $rentalCarsModel->delete($rentalCarId);

        // balikin status mobil
        $carsModel->update($carId, [
            'status' => 'available'
        ]);

        // hitung ulang total biaya
        $rentalsModel->calculateTotalCost($rentalId);

        return redirect()->to('/rentals/detail/' . $rentalId)
            ->with('success', 'Mobil berhasil dihapus dari rental');
    }

}
