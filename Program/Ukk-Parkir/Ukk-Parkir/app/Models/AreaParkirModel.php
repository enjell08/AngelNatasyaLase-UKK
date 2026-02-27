<?php

namespace App\Models;

use CodeIgniter\Model;

class AreaParkirModel extends Model
{
    protected $table            = 'tb_area_parkir';
    protected $primaryKey       = 'id_area';
    protected $allowedFields    = [
        'nama_area',
        'kapasitas',
        'terisi'
    ];

    protected $useTimestamps = false;
}