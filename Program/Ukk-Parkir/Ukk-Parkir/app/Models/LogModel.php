<?php

namespace App\Models;
use CodeIgniter\Model;

class LogModel extends Model
{
    protected $table = 'tb_log_aktivitas';
    protected $primaryKey = 'id_log';

    protected $allowedFields = [
        'id_user',
        'aktivitas',
        'waktu_akvifitas'
    ];
}