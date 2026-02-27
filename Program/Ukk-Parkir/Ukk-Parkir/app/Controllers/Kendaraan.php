<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KendaraanModel;
use App\Models\M_user;

class Kendaraan extends BaseController
{
    protected $kendaraanModel;
    protected $userModel;

    public function __construct()
    {
        $this->kendaraanModel = new KendaraanModel();
        $this->userModel      = new M_user();
    }

    // ======================
    // INDEX
    // ======================
    public function index()
    {
        $data['kendaraan'] = $this->kendaraanModel
                                  ->select('tb_kendaraan.*, tb_user.nama_lengkap')
                                  ->join('tb_user', 'tb_user.id_user = tb_kendaraan.id_user', 'left')
                                  ->findAll();

        return view('kendaraan/index', $data);
    }

    // ======================
    // FORM TAMBAH
    // ======================
    public function create()
    {
        $data['users'] = $this->userModel->findAll();
        return view('kendaraan/create', $data);
    }

    // ======================
    // STORE
    // ======================
    public function store()
    {
        $this->kendaraanModel->save([
            'plat_nomor'       => $this->request->getPost('plat_nomor'),
            'jenis_kendaraan'  => $this->request->getPost('jenis_kendaraan'),
            'warna'            => $this->request->getPost('warna'),
            'pemilik'          => $this->request->getPost('pemilik'),
            'id_user'          => $this->request->getPost('id_user'),
        ]);

        return redirect()->to('/kendaraan');
    }

    // ======================
    // EDIT
    // ======================
    public function edit($id)
    {
        $data['kendaraan'] = $this->kendaraanModel->find($id);
        $data['users']     = $this->userModel->findAll();

        return view('kendaraan/edit', $data);
    }

    // ======================
    // UPDATE
    // ======================
    public function update($id)
    {
        $this->kendaraanModel->update($id, [
            'plat_nomor'      => $this->request->getPost('plat_nomor'),
            'jenis_kendaraan' => $this->request->getPost('jenis_kendaraan'),
            'warna'           => $this->request->getPost('warna'),
            'pemilik'         => $this->request->getPost('pemilik'),
            'id_user'         => $this->request->getPost('id_user'),
        ]);

        return redirect()->to('/kendaraan');
    }

    // ======================
    // SOFT DELETE
    // ======================
    public function delete($id)
    {
        $this->kendaraanModel->delete($id);
        return redirect()->to('/kendaraan');
    }

    // ======================
    // TRASH
    // ======================
    public function trash()
    {
        $data['kendaraan'] = $this->kendaraanModel
                                  ->onlyDeleted()
                                  ->findAll();

        return view('kendaraan/trash', $data);
    }

    // ======================
    // RESTORE
    // ======================
    public function restore($id)
    {
        $this->kendaraanModel->update($id, ['deleted_at' => null]);
        return redirect()->to('/kendaraan/trash');
    }

    // ======================
    // DELETE PERMANEN
    // ======================
    public function deletePermanent($id)
    {
        $this->kendaraanModel->delete($id, true);
        return redirect()->to('/kendaraan/trash');
    }
}