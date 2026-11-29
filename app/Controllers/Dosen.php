<?php

namespace App\Controllers;

use App\Models\DosenModel;

class Dosen extends BaseController
{
    protected $dosenModel;

    public function __construct()
    {
        $this->dosenModel = new DosenModel();
    }

    public function index()
    {
        $data['dosen'] = $this->dosenModel->findAll();

        return view('dosen/index', $data);
    }

    public function create()
    {
        return view('dosen/create');
    }

    public function store()
    {
        $this->dosenModel->insert([
            'nidn'  => $this->request->getPost('nidn'),
            'nama'  => $this->request->getPost('nama'),
            'prodi' => $this->request->getPost('prodi')
        ]);

        return redirect()->to('/dosen')->with('success', 'Data dosen berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data['dosen'] = $this->dosenModel->find($id);

        if (!$data['dosen']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('dosen/edit', $data);
    }

    public function update($id)
    {
        $this->dosenModel->update($id, [
            'nidn'  => $this->request->getPost('nidn'),
            'nama'  => $this->request->getPost('nama'),
            'prodi' => $this->request->getPost('prodi')
        ]);

        return redirect()->to('/dosen')->with('success', 'Data dosen berhasil diubah.');
    }

    public function delete($id)
    {
        $this->dosenModel->delete($id);

        return redirect()->to('/dosen')->with('success', 'Data dosen berhasil dihapus.');
    }
}