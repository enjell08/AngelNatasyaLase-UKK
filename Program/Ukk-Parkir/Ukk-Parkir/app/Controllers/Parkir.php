<?php

namespace App\Controllers;

use App\Models\ParkirModel;
use App\Models\KendaraanModel;
use App\Models\AreaParkirModel;

class Parkir extends BaseController
{
    protected $parkirModel;
    protected $kendaraanModel;
    protected $areaModel;

    public function __construct()
    {
        $this->parkirModel    = new ParkirModel();
        $this->kendaraanModel = new KendaraanModel();
        $this->areaModel      = new AreaParkirModel();
    }

    // =============================
    // FORM MASUK
    // =============================
    public function masukForm()
    {
        $data['area'] = $this->areaModel->findAll();
        return view('parkir/masuk', $data);
    }

    // =============================
    // PROSES MASUK
    // =============================
    public function masuk()
    {
        $plat = $this->request->getPost('plat_nomor');
        $id_area = $this->request->getPost('id_area');

        // cek kendaraan
        $kendaraan = $this->kendaraanModel
                          ->where('plat_nomor', $plat)
                          ->first();

        if (!$kendaraan) {
            return redirect()->back()->with('error', 'Kendaraan tidak terdaftar!');
        }

        // cek kapasitas
        $area = $this->areaModel->find($id_area);

        if ($area['terisi'] >= $area['kapasitas']) {
            return redirect()->back()->with('error', 'Area parkir penuh!');
        }

        // cek apakah kendaraan masih di dalam
$cekMasuk = $this->parkirModel
    ->where('id_kendaraan', $kendaraan['id_kendaraan'])
    ->where('status', 'masuk')
    ->first();

if ($cekMasuk) {
    return redirect()->back()->with('error', 'Kendaraan masih berada di dalam area parkir!');
}

        // simpan parkir
$insertId = $this->parkirModel->insert([
    'id_kendaraan' => $kendaraan['id_kendaraan'],
    'id_area'      => $id_area,
    'waktu_masuk'  => date('Y-m-d H:i:s'),
    'status'       => 'masuk'
]);

// tambah slot
$this->areaModel->update($id_area, [
    'terisi' => $area['terisi'] + 1
]);

return redirect()->to('/parkir/strukMasuk/'.$insertId);
    }

    // =============================
    // PROSES KELUAR
    // =============================
    public function keluar($id)
{
    $parkir = $this->parkirModel->find($id);

    $waktuMasuk = strtotime($parkir['waktu_masuk']);
    $waktuKeluar = time();

    $durasiMenit = floor(($waktuKeluar - $waktuMasuk) / 60);

    $kendaraan = $this->kendaraanModel->find($parkir['id_kendaraan']);

    $total = 0;

    if ($durasiMenit <= 4) {
        $total = 0;
    } else {

        $jam = ceil($durasiMenit / 60);

        if ($kendaraan['jenis_kendaraan'] == 'motor') {
            $total = 2000;
            if ($jam > 1) {
                $total += ($jam - 1) * 1000;
            }
        }

        if ($kendaraan['jenis_kendaraan'] == 'mobil') {
            $total = 5000;
            if ($jam > 1) {
                $total += ($jam - 1) * 2000;
            }
        }
    }

    // kirim ke view pembayaran
    $data = [
        'parkir' => $parkir,
        'kendaraan' => $kendaraan,
        'durasi' => $durasiMenit,
        'total' => $total
    ];

    return view('parkir/pembayaran', $data);
}

    // =============================
    // DATA PARKIR AKTIF
    // =============================
    public function aktif()
    {
        $data['parkir'] = $this->parkirModel
            ->select('tb_parkir.*, tb_kendaraan.plat_nomor')
            ->join('tb_kendaraan', 'tb_kendaraan.id_kendaraan = tb_parkir.id_kendaraan')
            ->where('status', 'masuk')
            ->findAll();

        return view('parkir/aktif', $data);
    }


    public function bayar($id)
{
    $parkir = $this->parkirModel->find($id);

    $waktuMasuk = strtotime($parkir['waktu_masuk']);
    $waktuKeluar = time();

    $durasiMenit = ceil(($waktuKeluar - $waktuMasuk) / 60);

    $kendaraan = $this->kendaraanModel->find($parkir['id_kendaraan']);

    $total = 0;

    if ($durasiMenit <= 4) {
        $total = 0;
    } else {
        $jam = ceil($durasiMenit / 60);

        if ($kendaraan['jenis_kendaraan'] == 'motor') {
            $total = 2000;
            if ($jam > 1) {
                $total += ($jam - 1) * 1000;
            }
        }

        if ($kendaraan['jenis_kendaraan'] == 'mobil') {
            $total = 5000;
            if ($jam > 1) {
                $total += ($jam - 1) * 2000;
            }
        }
    }

    // update parkir
    $this->parkirModel->update($id, [
        'waktu_keluar' => date('Y-m-d H:i:s'),
        'durasi_menit' => $durasiMenit,
        'total_bayar'  => $total,
        'status'       => 'keluar'
    ]);

    // kurangi slot
    $area = $this->areaModel->find($parkir['id_area']);
    $this->areaModel->update($parkir['id_area'], [
        'terisi' => $area['terisi'] - 1
    ]);

    return redirect()->to('/parkir/struk/'.$id);
}

public function struk($id)
{
    $data['parkir'] = $this->parkirModel
        ->select('tb_parkir.*, tb_kendaraan.plat_nomor, tb_kendaraan.jenis_kendaraan')
        ->join('tb_kendaraan', 'tb_kendaraan.id_kendaraan = tb_parkir.id_kendaraan')
        ->find($id);

    return view('parkir/struk', $data);
}


// FORM KELUAR
public function keluarForm()
{
    return view('parkir/keluar');
}

public function prosesKeluar()
{
    $plat = $this->request->getPost('plat_nomor');

    $kendaraan = $this->kendaraanModel
        ->where('plat_nomor', $plat)
        ->first();

    if (!$kendaraan) {
        return redirect()->back()->with('error', 'Kendaraan tidak ditemukan!');
    }

    $parkir = $this->parkirModel
        ->where('id_kendaraan', $kendaraan['id_kendaraan'])
        ->where('status', 'masuk')
        ->first();

    if (!$parkir) {
        return redirect()->back()->with('error', 'Kendaraan tidak sedang parkir!');
    }

    $waktuMasuk = strtotime($parkir['waktu_masuk']);
    $waktuKeluar = time();

    $durasiMenit = ceil(($waktuKeluar - $waktuMasuk) / 60);

    $total = 0;

    if ($durasiMenit <= 4) {
        $total = 0;
    } else {

        $jam = ceil($durasiMenit / 60);

        if ($kendaraan['jenis_kendaraan'] == 'motor') {
            $total = 2000;
            if ($jam > 1) {
                $total += ($jam - 1) * 1000;
            }
        }

        if ($kendaraan['jenis_kendaraan'] == 'mobil') {
            $total = 5000;
            if ($jam > 1) {
                $total += ($jam - 1) * 2000;
            }
        }
    }

    $data = [
        'parkir' => $parkir,
        'kendaraan' => $kendaraan,
        'durasi' => $durasiMenit,
        'total' => $total
    ];

    return view('parkir/pembayaran', $data);
}

public function selesaiBayar($id)
{
    $parkir = $this->parkirModel->find($id);

    $waktuMasuk = strtotime($parkir['waktu_masuk']);
    $waktuKeluar = time();

    $durasiMenit = ceil(($waktuKeluar - $waktuMasuk) / 60);

    $kendaraan = $this->kendaraanModel->find($parkir['id_kendaraan']);

    $total = 0;

    if ($durasiMenit <= 4) {
        $total = 0;
    } else {
        $jam = ceil($durasiMenit / 60);

        if ($kendaraan['jenis_kendaraan'] == 'motor') {
            $total = 2000;
            if ($jam > 1) {
                $total += ($jam - 1) * 1000;
            }
        }

        if ($kendaraan['jenis_kendaraan'] == 'mobil') {
            $total = 5000;
            if ($jam > 1) {
                $total += ($jam - 1) * 2000;
            }
        }
    }

    // Update parkir
    $this->parkirModel->update($parkir['id_parkir'], [
        'waktu_keluar' => date('Y-m-d H:i:s'),
        'durasi_menit' => $durasiMenit,
        'total_bayar'  => $total,
        'status'       => 'keluar'
    ]);

    // Kurangi slot
    $area = $this->areaModel->find($parkir['id_area']);
    $this->areaModel->update($parkir['id_area'], [
        'terisi' => $area['terisi'] - 1
    ]);

    return redirect()->to('/parkir/struk/'.$parkir['id_parkir']);
}

public function strukMasuk($id)
{
    $data['parkir'] = $this->parkirModel
        ->select('tb_parkir.*, tb_kendaraan.plat_nomor')
        ->join('tb_kendaraan', 'tb_kendaraan.id_kendaraan = tb_parkir.id_kendaraan')
        ->find($id);

    return view('parkir/struk_masuk', $data);
}

}