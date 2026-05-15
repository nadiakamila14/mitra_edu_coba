<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    // Nama tabel di database
    protected $table            = 'users'; 
    
    // Nama kolom kunci utama
    protected $primaryKey       = 'id_user';

    // Izinkan kolom ini diisi saat proses Insert atau Update
    protected $allowedFields    = ['password', 'nama_lengkap', 'email', 'no_telepon', 'alamat', 'role', 'is_active'];


    /**
     * Fungsi custom untuk mencari user berdasarkan email
     */
    public function getUserByEmail($email)
    {
        return $this->where('email', $email)->first();
    }

    /**
     * Fungsi custom untuk mencari user berdasarkan keyword di nama atau email
     */
    public function search($keyword)
    {
        return $this->like('nama_lengkap', $keyword)
                    ->orLike('email', $keyword);
    }
}