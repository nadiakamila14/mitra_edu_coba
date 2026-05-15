<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class TestimoniModel extends Model
{
    protected $table            = 'testimoni';
    protected $primaryKey       = 'id_testimoni';
    protected $useAutoIncrement = true;
    protected $allowedFields    = ['nama', 'universitas', 'jurusan', 'asal_sekolah', 'deskripsi'];

    public function search($keyword)
    {
        return $this->table($this->table)
                    ->groupStart()
                        ->like('nama', $keyword)
                        ->orLike('universitas', $keyword)
                        ->orLike('asal_sekolah', $keyword)
                    ->groupEnd();
    }
}