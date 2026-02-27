<?php

namespace App\Models;

use CodeIgniter\Model;

class M_user extends Model
{
    protected $table = 'tb_user';
    protected $primaryKey = 'id_user';

    protected $allowedFields = [
        'nama_lengkap',
        'username',
        'password',
        'role',
        'status_aktif'
    ];

    protected $useSoftDeletes = true;
    protected $deletedField   = 'deleted_at';
}