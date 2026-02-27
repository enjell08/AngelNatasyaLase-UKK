<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table            = 'tb_transaksi';
    protected $primaryKey       = 'id_parkir';
    protected $allowedFields    = [
        'id_kendaraan',
        'waktu_masuk',
        'waktu_keluar',
        'id_tarif',
        'durasi_jam',
        'biaya_total',
        'status',
        'id_user',
        'id_area'
    ];

    protected $useTimestamps = false;

    // JOIN untuk ambil data lengkap transaksi
    public function getTransaksiLengkap()
    {
        return $this->select('tb_transaksi.*, tb_kendaraan.plat_nomor, tb_tarif.tarif_per_jam, tb_user.nama_lengkap, tb_area_parkir.nama_area')
            ->join('tb_kendaraan', 'tb_kendaraan.id_kendaraan = tb_transaksi.id_kendaraan')
            ->join('tb_tarif', 'tb_tarif.id_tarif = tb_transaksi.id_tarif')
            ->join('tb_user', 'tb_user.id_user = tb_transaksi.id_user')
            ->join('tb_area_parkir', 'tb_area_parkir.id_area = tb_transaksi.id_area')
            ->findAll();
    }
}