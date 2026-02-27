<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
public function admin_index()
{
    $userModel      = new \App\Models\M_user();
    $kendaraanModel = new \App\Models\KendaraanModel();
    $areaModel      = new \App\Models\AreaParkirModel();

    $data = [
        'total_user'      => $userModel->countAll(),
        'total_kendaraan' => $kendaraanModel->countAll(),
        'total_area'      => $areaModel->countAll(),
    ];

    return view('dashboard', $data);
}
}