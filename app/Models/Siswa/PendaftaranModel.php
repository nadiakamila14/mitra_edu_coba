<?php

namespace App\Models\Siswa;

use CodeIgniter\Model;

class PendaftaranModel extends Model
{
    protected $table            = 'pendaftaran'; 
    protected $primaryKey       = 'id_pendaftaran';
    protected $useAutoIncrement = true;
    
    protected $allowedFields    = ['id_siswa', 'id_kelas', 'tanggal_daftar', 'status_pendaftaran', 'id_admin'];

    protected $useTimestamps    = false;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
}