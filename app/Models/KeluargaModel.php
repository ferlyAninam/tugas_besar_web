<?php

namespace App\Models;

use CodeIgniter\Model;

class KeluargaModel extends Model
{
    protected $table      = 'keluarga';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'hubungan','tempat_lahir','tanggal_lahir','jenis_kelamin', 'alamat','created_by','foto'];
    protected $useTimestamps = true;
}