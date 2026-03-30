<?php

namespace App\Controllers;

use App\Models\JasaModel;

class Jasa extends BaseController
{
    protected $jasaModel;

    public function __construct()
    {
        $this->jasaModel = new JasaModel();
    }

    public function index()
    {
        $companyId = session('company_id');

        $data = [
            'title' => 'Jasa',
            'jasa' => $this->jasaModel
                ->where('company_id', $companyId)
                ->findAll()
        ];

        return view('jasa/index', $data);
    }

    public function create()
    {
        return view('jasa/create', [
            'title' => 'Tambah Jasa'
        ]);
    }

    public function store()
    {
        $rules = [
            'nama_jasa' => [
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required' => 'Nama jasa wajib diisi',
                    'min_length' => 'Minimal 3 karakter'
                ]
            ],
            'harga' => [
                'rules' => 'required|numeric',
                'errors' => [
                    'required' => 'Harga wajib diisi',
                    'numeric' => 'Harga harus angka'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->jasaModel->save([
            'company_id' => session('company_id'),
            'nama_jasa'  => $this->request->getPost('nama_jasa'),
            'harga'      => $this->request->getPost('harga'),
        ]);

        return redirect()->to('/jasa')->with('success', 'Jasa berhasil ditambahkan');
    }

    public function edit($id)
    {
        $companyId = session('company_id');

        $jasa = $this->jasaModel
            ->where('id_jasa', $id)
            ->where('company_id', $companyId)
            ->first();

        if (!$jasa) {
            return redirect()->to('/jasa')->with('error', 'Data tidak ditemukan');
        }

        return view('jasa/edit', [
            'title' => 'Edit Jasa',
            'jasa' => $jasa
        ]);
    }

    public function update($id)
    {
        $rules = [
            'nama_jasa' => 'required|min_length[3]',
            'harga' => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->jasaModel->update($id, [
            'nama_jasa' => $this->request->getPost('nama_jasa'),
            'harga'     => $this->request->getPost('harga'),
        ]);

        return redirect()->to('/jasa')->with('success', 'Jasa berhasil diupdate');
    }

    public function delete($id)
    {
        $companyId = session('company_id');

        $jasa = $this->jasaModel
            ->where('id_jasa', $id)
            ->where('company_id', $companyId)
            ->first();

        if ($jasa) {
            $this->jasaModel->delete($id);
        }

        return redirect()->to('/jasa')->with('success', 'Jasa berhasil dihapus');
    }

    public function search()
    {
        $keyword   = $this->request->getGet('q');
        $companyId = session('company_id');

        $data = $this->jasaModel
            ->like('nama_jasa', $keyword)
            ->where('company_id', $companyId)
            ->findAll(10);

        $result = [];

        foreach ($data as $d) {
            $result[] = [
                'id'    => $d['id_jasa'],
                'text'  => $d['nama_jasa'],
                'harga' => $d['harga']
            ];
        }

        return $this->response->setJSON($result);
    }
}
