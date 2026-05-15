<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class ListdataModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id_user';
    protected $useAutoIncrement = true;
    protected $allowedFields    = ['nama_lengkap', 'email', 'password', 'no_telepon', 'alamat', 'role', 'is_active'];

    public function search($keyword)
    {
        return $this->table($this->table)
                    ->groupStart()
                        ->like('nama_lengkap', $keyword)
                        ->orLike('email', $keyword)
                    ->groupEnd();
    }
}