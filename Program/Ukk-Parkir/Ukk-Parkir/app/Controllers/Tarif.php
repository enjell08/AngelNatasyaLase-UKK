<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TarifModel;

class Tarif extends BaseController
{
    protected $tarifModel;

    public function __construct()
    {
        $this->tarifModel = new TarifModel();
    }

    // =========================
    // TAMPIL DATA
    // =========================
    public function index()
    {
        $data['tarif'] = $this->tarifModel->findAll();
        return view('tarif/index', $data);
    }

    // =========================
    // FORM TAMBAH
    // =========================
    public function create()
    {
        return view('tarif/create');
    }

    // =========================
    // SIMPAN
    // =========================
    public function store()
    {
        $this->tarifModel->save([
            'jenis_kendaraan' => $this->request->getPost('jenis_kendaraan'),
            'tarif_per_jam'   => $this->request->getPost('tarif_per_jam')
        ]);

        return redirect()->to('/tarif');
    }

    // =========================
    // FORM EDIT
    // =========================
    public function edit($id)
    {
        $data['tarif'] = $this->tarifModel->find($id);
        return view('tarif/edit', $data);
    }

    // =========================
    // UPDATE
    // =========================
    public function update($id)
    {
        $this->tarifModel->update($id, [
            'jenis_kendaraan' => $this->request->getPost('jenis_kendaraan'),
            'tarif_per_jam'   => $this->request->getPost('tarif_per_jam')
        ]);

        return redirect()->to('/tarif');
    }

    // =========================
    // DELETE
    // =========================
    public function delete($id)
    {
        $this->tarifModel->delete($id);
        return redirect()->to('/tarif');
    }
}