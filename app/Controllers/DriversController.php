<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class DriversController extends BaseController
{
    public function index()
    {
        $DriversModel = new \App\Models\DriversModel(); //menghubungkan file model ke controller
        $keyword = $this->request->getGet('keyword');
        $data = [
            'title' => 'Data Drivers',
            'drivers' =>  $DriversModel->getDrivers(5, 'drivers', $keyword),
            'pager' => $DriversModel->pager,
            'perPage' => 5,
            'keyword' => $keyword,
        ];
          return view('drivers/index', $data); //mengirimkan data ke folder drivers/index.php
    }

    public function create ()
    {
        $DriversModel = new \App\Models\DriversModel();
        $data = [
            'title' => 'Drivers',
            'subtitle' => 'Tambah Data Driver',
            'drivers' => $DriversModel->findAll()
        ];

        return view('drivers/create', $data);
    }

    public function insert ()
    {
        $DriversModel = new \App\Models\DriversModel();
        $DriversModel->insert([
            'name' => $this->request->getPost('name'),
            'phone' => $this->request->getPost('phone'),
            'license_number' => $this->request->getPost('license_number'),
            'status' => $this->request->getPost('status')
        ]);

        //Mengembalikan ke index buku flash message "success"
        return redirect()->to('/drivers')->with('success', 'Data Berhasil disimpan');
    }

    public function edit($id)
    {
        $DriversModel = new \App\Models\DriversModel();

        $data = [
            'title'     => 'Drivers',
            'subtitle'  => 'Edit Data Drivers',
            'drivers'   => $DriversModel->find($id),
        ];

        return view('Drivers/edit', $data);
    }

    public function update($id)
    {
       $DriversModel = new \App\Models\DriversModel();

        $rules = [
        'name'           => 'required',
        'phone'          => 'required',
        'license_number' => "required|is_unique[drivers.license_number,driver_id,$id]",
        'status'         => 'required'
    ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $DriversModel->update($id, [
            'name' => $this->request->getPost('name'),
            'phone' => $this->request->getPost('phone'),
            'license_number' => $this->request->getPost('license_number'),
            'status' => $this->request->getPost('status')
        ]);

        return redirect()->to('/drivers')->with('success', 'Data Drivers berhasil diupdate');
    }

    public function delete($id)
    {
        $DriversModel = new \App\Models\DriversModel();

        $drivers = $DriversModel->find($id);
        if(!$drivers) {
            throw PageNotFoundException::forPageNotFound('Data Drivers tidak ditemukan');
        }

        $DriversModel->delete($id);
        return redirect()->to('/drivers')->with('success', 'Data Drivers berhasil dihapus');
    }

}
