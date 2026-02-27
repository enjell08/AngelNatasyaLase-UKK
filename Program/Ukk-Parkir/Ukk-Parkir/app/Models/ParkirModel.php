<?php

namespace App\Models;

use CodeIgniter\Model;

class ParkirModel extends Model
{
    protected $table = 'tb_parkir';
    protected $primaryKey = 'id_parkir';

    protected $allowedFields = [
        'id_kendaraan',
        'id_area',
        'waktu_masuk',
        'waktu_keluar',
        'durasi_menit',
        'total_bayar',
        'status'
    ];
}