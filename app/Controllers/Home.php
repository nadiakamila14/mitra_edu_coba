<?php

namespace App\Controllers;

use App\Models\Admin\KelasModel;

class Home extends BaseController
{
    public function index()
    {
        $kelasModel = new KelasModel();

        // Mengambil data kelas agar section produk di Landing Page terisi otomatis
        $data = [
            'title' => 'Mitra Edu Center - Home',
            'kelas' => $kelasModel->findAll()
        ];

        return view('Landing', $data);
    }
}