<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class CarsController extends BaseController
{
    public function index()
    {
        $CarsModel = new \App\Models\CarsModel(); //menghubungkan file model ke controller
        $keyword = $this->request->getGet('keyword');
        $data = [
            'title' => 'Data Cars',
            'cars' =>  $CarsModel->getCars(5, 'cars', $keyword),
            'pager' => $CarsModel->pager,
            'perPage' => 5,
            'keyword' => $keyword,
        ];
          return view('cars/index', $data); //mengirimkan data ke folder cars/index.php
    }

     public function create ()
    {
        $CarsModel = new \App\Models\CarsModel();
        $data = [
            'title' => 'Cars',
            'subtitle' => 'Tambah Data Mobil',
            'cars' => $CarsModel->findAll()
        ];

        return view('cars/create', $data);
    }

    public function insert ()
    {
        $CarsModel = new \App\Models\CarsModel();

        $data = [
            'plate_number' => $this->request->getPost('plate_number'),
            'brand' => $this->request->getPost('brand'),
            'model' => $this->request->getPost('model'),
            'year' => $this->request->getPost('year'),
            'daily_rate' => $this->request->getPost('daily_rate'),
            'status' => $this->request->getPost('status'),
        ];

        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $uploadPath = FCPATH . 'uploads/cars';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            $newName = $image->getRandomName();
            $image->move($uploadPath, $newName);
            $data['image'] = $newName;
        }

        $CarsModel->insert($data);

        //Mengembalikan ke index buku flash message "success"
        return redirect()->to('/cars')->with('success', 'Data Berhasil disimpan');
    }

     public function edit($id)
    {
        $CarsModel = new \App\Models\CarsModel();

        $data = [
            'title'     => 'Cars',
            'subtitle'  => 'Edit Data Cars',
            'cars'   => $CarsModel->find($id),
        ];

        return view('Cars/edit', $data);
    }

    public function update($id)
    {
       $CarsModel = new \App\Models\CarsModel();

       $car = $CarsModel->find($id);
       if (!$car) {
           throw new \CodeIgniter\Exceptions\PageNotFoundException('Car not found');
       }

        $data = [
            'plate_number' => $this->request->getPost('plate_number'),
            'brand' => $this->request->getPost('brand'),
            'model' => $this->request->getPost('model'),
            'year' => $this->request->getPost('year'),
            'daily_rate' => $this->request->getPost('daily_rate'),
            'status' => $this->request->getPost('status')
        ];

        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            // Delete old image if exists
            $uploadPath = FCPATH . 'uploads/cars';
            if ($car['image'] && file_exists($uploadPath . '/' . $car['image'])) {
                unlink($uploadPath . '/' . $car['image']);
            }
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            $newName = $image->getRandomName();
            $image->move($uploadPath, $newName);
            $data['image'] = $newName;
        }

        $CarsModel->update($id, $data);

        return redirect()->to('/cars')->with('success', 'Data Cars berhasil diupdate');
    }

    public function delete($id)
    {
        $CarsModel = new \App\Models\CarsModel();

        $cars = $CarsModel->find($id);
        if(!$cars) {
            throw PageNotFoundException::forPageNotFound('Data Cars tidak ditemukan');
        }

        // Delete image if exists
        $uploadPath = FCPATH . 'uploads/cars';
        if ($cars['image'] && file_exists($uploadPath . '/' . $cars['image'])) {
            unlink($uploadPath . '/' . $cars['image']);
        }

        $CarsModel->delete($id);
        return redirect()->to('/cars')->with('success', 'Data Cars berhasil dihapus');
    }
}
