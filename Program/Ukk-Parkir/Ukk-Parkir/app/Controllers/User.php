<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\M_user;
use App\Models\LogModel;

class User extends BaseController
{
    protected $userModel;
    protected $logModel;

    public function __construct()
    {
        $this->userModel = new M_user();
        $this->logModel  = new LogModel();
    }

    // ==============================
    // FUNCTION LOG AKTIVITAS
    // ==============================
    private function logAktivitas($pesan)
    {
        $this->logModel->save([
            'id_user' => session()->get('id_user'), // pastikan login sudah ada
            'aktivitas' => $pesan,
            'waktu_aktivitas' => date('Y-m-d H:i:s')
        ]);
    }

    // ==============================
    // TAMPIL DATA
    // ==============================
    public function index()
    {
        $data['users'] = $this->userModel->findAll();
        return view('user/index', $data);
    }

    // ==============================
    // FORM TAMBAH
    // ==============================
    public function create()
    {
        return view('user/create');
    }

    // ==============================
    // SIMPAN DATA
    // ==============================
    public function store()
    {
        $this->userModel->save([
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'username'     => $this->request->getPost('username'),
            'password'     => password_hash(
                                $this->request->getPost('password'),
                                PASSWORD_DEFAULT
                              ),
            'role'         => $this->request->getPost('role'),
            'status_aktif' => $this->request->getPost('status_aktif')
        ]);

        $this->logAktivitas("Menambah user baru");

        return redirect()->to('/user');
    }

    // ==============================
    // FORM EDIT
    // ==============================
    public function edit($id)
    {
        $data['user'] = $this->userModel->find($id);

        if (!$data['user']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('user/edit', $data);
    }

    // ==============================
    // UPDATE DATA
    // ==============================
    public function update($id)
    {
        $data = [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'username'     => $this->request->getPost('username'),
            'role'         => $this->request->getPost('role'),
            'status_aktif' => $this->request->getPost('status_aktif')
        ];

        // Jika password diisi, update
        if ($this->request->getPost('password')) {
            $data['password'] = password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            );
        }

        $this->userModel->update($id, $data);

        $this->logAktivitas("Mengedit user ID $id");

        return redirect()->to('/user');
    }

    // ==============================
    // SOFT DELETE
    // ==============================
    public function delete($id)
    {
        $this->userModel->delete($id);

        $this->logAktivitas("Soft delete user ID $id");

        return redirect()->to('/user');
    }

    // ==============================
    // DATA TRASH
    // ==============================
    public function trash()
    {
        $data['users'] = $this->userModel
                                ->onlyDeleted()
                                ->findAll();

        return view('user/trash', $data);
    }

    // ==============================
    // RESTORE DATA
    // ==============================
    public function restore($id)
    {
        $this->userModel
             ->update($id, ['deleted_at' => null]);

        $this->logAktivitas("Restore user ID $id");

        return redirect()->to('/user/trash');
    }

    // ==============================
    // DELETE PERMANEN
    // ==============================
    public function deletePermanent($id)
    {
        $this->userModel->delete($id, true);

        $this->logAktivitas("Hapus permanen user ID $id");

        return redirect()->to('/user/trash');
    }
}