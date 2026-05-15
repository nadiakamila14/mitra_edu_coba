<?php

namespace App\Models;

use CodeIgniter\Model;

class PembayaranModel extends Model
{
    protected $table            = 'pembayaran';
    protected $primaryKey       = 'id_pembayaran';
    protected $allowedFields    = ['id_pendaftaran', 'tanggal_pembayaran', 'nominal_bayar', 'bukti_transfer', 'status_pembayaran', 'id_admin'];
    protected $useTimestamps    = false;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
}