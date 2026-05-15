<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\Admin\KelasModel;
use App\Models\PendaftaranModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $kelasModel = new KelasModel();
        $pendaftaranModel = new PendaftaranModel();

        $data = [
            'title'         => 'Dashboard Superadmin',
            'count_admin'   => $userModel->where('role', 'admin')->countAllResults(),
            'count_teacher' => $userModel->where('role', 'teacher')->countAllResults(),
            'count_siswa'   => $userModel->where('role', 'siswa')->countAllResults(),
            'count_kelas'   => $kelasModel->countAllResults(),
            'recent_pendaftaran' => $pendaftaranModel->select('pendaftaran.*, users.nama_lengkap, kelas.kategori_tingkat')
                ->join('users', 'users.id_user = pendaftaran.id_siswa')
                ->join('kelas', 'kelas.id_kelas = pendaftaran.id_kelas')
                ->orderBy('pendaftaran.id_pendaftaran', 'DESC')
                ->limit(5)
                ->findAll(),
            'pending_pendaftaran' => $pendaftaranModel->where('status_pendaftaran', 'Menunggu ACC')->countAllResults()
        ];

        return view('Admin/dashboard', $data);
    }
}