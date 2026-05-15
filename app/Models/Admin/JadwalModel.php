<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class JadwalModel extends Model
{
    protected $table            = 'jadwal'; // Pastikan nama tabel di DB sama
    protected $primaryKey       = 'id_jadwal';
    protected $useAutoIncrement = false;
    protected $allowedFields    = ['jenis_paket', 'hari', 'jam_mulai', 'jam_selesai', 'kuota_slot', 'id_guru'];

    public function search($keyword)
    {
        return $this->table($this->table)
                    ->groupStart()
                        ->like('hari', $keyword)
                        ->orLike('jenis_paket', $keyword)
                    ->groupEnd();
    }

    public function getJadwalByGuru($id_guru)
    {
        return $this->where('id_guru', $id_guru)->findAll();
    }

    public function getJadwalAktif()
    {
        return $this->findAll(); 
    }
}
