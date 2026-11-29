<?php

namespace App\Controllers;

use App\Models\MataKuliahModel;

class MataKuliah extends BaseController
{
    protected $mataKuliahModel;

    public function __construct()
    {
        $this->mataKuliahModel = new MataKuliahModel();
    }

    public function index()
    {
        $data['matakuliah'] = $this->mataKuliahModel->findAll();

        return view('matakuliah/index', $data);
    }

    public function create()
    {
        return view('matakuliah/create');
    }

    public function store()
    {
        $this->mataKuliahModel->insert([
            'kode_mk' => $this->request->getPost('kode_mk'),
            'nama_mk' => $this->request->getPost('nama_mk'),
            'sks' => $this->request->getPost('sks'),
            'semester' => $this->request->getPost('semester')
        ]);

        return redirect()->to('/mata-kuliah')
            ->with('success', 'Data mata kuliah berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data['matakuliah'] = $this->mataKuliahModel->find($id);

        if (!$data['matakuliah']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('matakuliah/edit', $data);
    }

    public function update($id)
    {
        $this->mataKuliahModel->update($id, [
            'kode_mk' => $this->request->getPost('kode_mk'),
            'nama_mk' => $this->request->getPost('nama_mk'),
            'sks' => $this->request->getPost('sks'),
            'semester' => $this->request->getPost('semester')
        ]);

        return redirect()->to('/mata-kuliah')
            ->with('success', 'Data mata kuliah berhasil diubah.');
    }

    public function delete($id)
    {
        $this->mataKuliahModel->delete($id);

        return redirect()->to('/mata-kuliah')
            ->with('success', 'Data mata kuliah berhasil dihapus.');
    }
}