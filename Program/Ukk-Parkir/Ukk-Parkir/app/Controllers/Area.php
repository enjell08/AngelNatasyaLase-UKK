<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AreaParkirModel;

class Area extends BaseController
{
    protected $areaModel;

    public function __construct()
    {
        $this->areaModel = new AreaParkirModel();
    }

    // =========================
    // TAMPIL DATA
    // =========================
    public function index()
    {
        $data['area'] = $this->areaModel->findAll();
        return view('area/index', $data);
    }

    // =========================
    // FORM TAMBAH
    // =========================
    public function create()
    {
        return view('area/create');
    }

    // =========================
    // SIMPAN
    // =========================
    public function store()
    {
        $this->areaModel->save([
            'nama_area' => $this->request->getPost('nama_area'),
            'kapasitas' => $this->request->getPost('kapasitas'),
            'terisi'    => 0
        ]);

        return redirect()->to('/area');
    }

    // =========================
    // FORM EDIT
    // =========================
    public function edit($id)
    {
        $data['area'] = $this->areaModel->find($id);
        return view('area/edit', $data);
    }

    // =========================
    // UPDATE
    // =========================
    public function update($id)
    {
        $this->areaModel->update($id, [
            'nama_area' => $this->request->getPost('nama_area'),
            'kapasitas' => $this->request->getPost('kapasitas'),
            'terisi'    => $this->request->getPost('terisi')
        ]);

        return redirect()->to('/area');
    }

    // =========================
    // DELETE
    // =========================
    public function delete($id)
    {
        $this->areaModel->delete($id);
        return redirect()->to('/area');
    }
}