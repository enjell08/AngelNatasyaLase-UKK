<?php

namespace App\Models;

use CodeIgniter\Model;

class TarifModel extends Model
{
    protected $table            = 'tb_tarif';
    protected $primaryKey       = 'id_tarif';
    protected $allowedFields    = [
        'jenis_kendaraan',
        'tarif_per_jam'
    ];

    protected $useTimestamps = false;
}