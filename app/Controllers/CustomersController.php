<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class CustomersController extends BaseController
{
    public function index()
    {
        $CustomersModel = new \App\Models\CustomersModel(); //menghubungkan file model ke controller
        $keyword = $this->request->getGet('keyword');
        $data = [
            'title' => 'Data Customers',
            'customers' =>  $CustomersModel->getCustomers(5, 'customers', $keyword),
            'pager' => $CustomersModel->pager,
            'perPage' => 5,
            'keyword' => $keyword,
        ];
          return view('customers/index', $data); //mengirimkan data ke folder customers/index.php
    }

    public function create ()
    {
        $CustomersModel = new \App\Models\CustomersModel();
        $data = [
            'title' => 'Customers',
            'subtitle' => 'Tambah Data Customer',
            'customers' => $CustomersModel->findAll()
        ];

        return view('customers/create', $data);
    }

    public function insert ()
    {
        $CustomersModel = new \App\Models\CustomersModel();

        $CustomersModel->insert([
            'name' => $this->request->getPost('name'),
            'phone' => $this->request->getPost('phone'),
            'email' => $this->request->getPost('email'),
            'license_number' => $this->request->getPost('license_number'),
            'address' => $this->request->getPost('address')
        ]);

        //Mengembalikan ke index buku flash message "success"
        return redirect()->to('/customers')->with('success', 'Data Berhasil disimpan');
    }

    public function edit($id)
    {
        $CustomersModel = new \App\Models\CustomersModel();

        $data = [
            'title'     => 'Customers',
            'subtitle'  => 'Edit Data Customers',
            'customers'   => $CustomersModel->find($id),
        ];

        return view('Customers/edit', $data);
    }

    public function update($id)
    {
       $CustomersModel = new \App\Models\CustomersModel();

       $license_number = $this->request->getPost('license_number');

        $CustomersModel->update($id, [
            'name' => $this->request->getPost('name'),
            'phone' => $this->request->getPost('phone'),
            'email' => $this->request->getPost('email'),
            'license_number' => $license_number !== '' ? $license_number : null,
            'address' => $this->request->getPost('address')
        ]);

        return redirect()->to('/customers')->with('success', 'Data Customers berhasil diupdate');
    }

    public function delete($id)
    {
        $CustomersModel = new \App\Models\CustomersModel();

        $customers = $CustomersModel->find($id);
        if(!$customers) {
            throw PageNotFoundException::forPageNotFound('Data Customers tidak ditemukan');
        }

        $CustomersModel->delete($id);
        return redirect()->to('/customers')->with('success', 'Data Customers berhasil dihapus');
    }
}
