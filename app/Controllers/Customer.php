<?php

namespace App\Controllers;

use App\Models\CustomerModel;

class Customer extends BaseController
{
    protected $customerModel;

    public function __construct()
    {
        $this->customerModel = new CustomerModel();
    }

    public function index()
    {
        $companyId = session('company_id');

        $data = [
            'title' => 'customer',
            'customers' => $this->customerModel
                ->where('company_id', $companyId)
                ->findAll()
        ];

        return view('customer/index', $data);
    }

    public function create()
    {
        return view('customer/create', [
            'title' => 'Tambah Customer'
        ]);
    }

    public function store()
    {
        $rules = [
            'nama_customer' => [
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required'   => 'Nama wajib diisi',
                    'min_length' => 'Nama minimal 3 karakter'
                ]
            ],
            'telepon' => [
                'rules' => 'required|numeric|min_length[10]',
                'errors' => [
                    'required'   => 'Telepon wajib diisi',
                    'numeric'    => 'Telepon harus angka',
                    'min_length' => 'Telepon minimal 10 digit'
                ]
            ],
            'alamat' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Alamat wajib diisi'
                ]
            ]
        ];

        // VALIDASI
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // SIMPAN DATA
        $this->customerModel->save([
            'company_id'    => session('company_id'), // tetap dipertahankan
            'nama_customer' => $this->request->getPost('nama_customer'),
            'alamat'        => $this->request->getPost('alamat'),
            'telepon'       => $this->request->getPost('telepon'),
            'email'         => $this->request->getPost('email'),
        ]);

        // REDIRECT
        return redirect()->to('/customer')->with('success', 'Customer berhasil ditambahkan');
    }

    public function edit($id)
    {
        $companyId = session('company_id');

        $customer = $this->customerModel
            ->where('id_customer', $id)
            ->where('company_id', $companyId)
            ->first();

        if (!$customer) {
            return redirect()->to('/customer')->with('error', 'Data tidak ditemukan');
        }

        return view('customer/edit', [
            'title' => 'Edit Customer',
            'customer' => $customer
        ]);
    }

    public function update($id)
    {
        $rules = [
            'nama_customer' => 'required|min_length[3]',
            'telepon' => 'required|min_length[10]',
            'alamat' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->customerModel->update($id, [
            'nama_customer' => $this->request->getPost('nama_customer'),
            'alamat'        => $this->request->getPost('alamat'),
            'telepon'       => $this->request->getPost('telepon'),
            'email'         => $this->request->getPost('email'),
        ]);

        return redirect()->to('/customer')->with('success', 'Data berhasil diupdate');
    }

    public function delete($id)
    {
        $companyId = session('company_id');

        $customer = $this->customerModel
            ->where('id_customer', $id)
            ->where('company_id', $companyId)
            ->first();

        if ($customer) {
            $this->customerModel->delete($id);
        }

        return redirect()->to('/customer')->with('success', 'Data berhasil dihapus');
    }

    public function search()
    {
        $keyword   = $this->request->getGet('q');
        $companyId = session('company_id');

        $data = $this->customerModel
            ->like('nama_customer', $keyword)
            ->where('company_id', $companyId)
            ->findAll(10);

        $result = [];

        foreach ($data as $d) {
            $result[] = [
                'id'   => $d['id_customer'],
                'text' => $d['nama_customer']
            ];
        }

        return $this->response->setJSON($result);
    }
}
