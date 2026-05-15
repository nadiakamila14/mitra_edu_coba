<?php

namespace App\Models\Siswa;

use CodeIgniter\Model;

class DetailJadwalModel extends Model
{
    protected $table            = 'detail_jadwal';
    protected $primaryKey       = 'id_detail_jadwal'; // Asumsi ada primary key di tabel ini
    protected $useAutoIncrement = true;
    protected $allowedFields    = ['id_pendaftaran', 'id_jadwal'];
    protected $useTimestamps    = false;
}