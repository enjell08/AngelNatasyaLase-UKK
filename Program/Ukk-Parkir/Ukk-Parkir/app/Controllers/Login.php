<?php

namespace App\Controllers;

use App\Models\M_umum;
use App\Models\LogModel;
use App\Models\M_login;

class Login extends BaseController
{
    protected $logModel;

    public function __construct()
    {
        $this->logModel = new LogModel();
    }

    // FUNCTION LOG
    protected function logAktivitas($id_user, $aktivitas)
    {
        $this->logModel->insert([
            'id_user'         => $id_user,
            'aktivitas'       => $aktivitas,
            'waktu_aktivitas' => date('Y-m-d H:i:s')
        ]);
    }

    public function Login()
    {
        echo view('login');
    }

    public function aksi_login()
    {
        $recaptcha_secret = "6LdVpKQrAAAAADJL_zIfiuTRfSMASME2VMSggSis";
        $recaptcha_response = $this->request->getPost('g-recaptcha-response');

        if (!$recaptcha_response) {
            $this->logAktivitas(null, "Gagal login - reCAPTCHA kosong");
            return redirect()->to('login/login')->with('error', 'Mohon isi reCAPTCHA.');
        }

        $verify_url = "https://www.google.com/recaptcha/api/siteverify";
        $response = file_get_contents($verify_url . "?secret=" . $recaptcha_secret . "&response=" . $recaptcha_response);
        $response_keys = json_decode($response, true);

        if (!isset($response_keys["success"]) || $response_keys["success"] !== true) {
            $this->logAktivitas(null, "Gagal login - reCAPTCHA tidak valid");
            return redirect()->to('login/login')->with('error', 'Verifikasi reCAPTCHA gagal.');
        }

        // ================= INPUT LOGIN
        $email    = $this->request->getPost('username');
        $password = $this->request->getPost('pass');

        $San = new M_umum();
        $user = $San->getWhere('tb_user', ['username' => $email]);

        // ================= EMAIL TIDAK DITEMUKAN
        if (!$user) {
            $this->logAktivitas(null, "Gagal login - Username tidak ditemukan: " . $email);
            return redirect()->back()->with('error', 'Username tidak ditemukan');
        }

        // ================= PASSWORD SALAH
        if (md5($password) !== $user->password) {
            $this->logAktivitas($user->id_user, "Gagal login - Password salah");
            return redirect()->back()->with('error', 'Password salah');
        }

        // ================= LOGIN BERHASIL
        session()->set([
            'id_user'   => $user->id_user,
            'role'      => $user->role,
            'login'     => true,
            'login_time'=> time()
        ]);

        $this->logAktivitas($user->id_user, "Berhasil login sebagai " . $user->role);

        // ================= REDIRECT ROLE
        switch ($user->role) {
            case 'admin':
                return redirect()->to('dashboard/admin_index');
            case 'petugas':
                return redirect()->to('parkir/masukForm');
            case 'owner':
                return redirect()->to('laporan/index');
            default:
                return redirect()->to('/logout');
        }
    }
}
