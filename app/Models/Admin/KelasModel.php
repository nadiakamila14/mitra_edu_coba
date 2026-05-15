<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class KelasModel extends Model
{
    protected $table            = 'kelas';
    protected $primaryKey       = 'id_kelas';
    protected $useAutoIncrement = true;
    protected $allowedFields    = ['kategori_tingkat', 'deskripsi', 'harga_kelas'];

    public function search($keyword)
    {
        return $this->table($this->table)
                    ->groupStart()
                        ->like('kategori_tingkat', $keyword)
                        ->orLike('deskripsi', $keyword)
                    ->groupEnd();
    }
}