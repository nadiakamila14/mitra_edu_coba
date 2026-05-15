<?php

namespace App\Controllers\Guru;

use App\Controllers\BaseController;
use App\Models\AbsensiModel;
use App\Models\Admin\KelasModel;

class Report extends BaseController
{
    protected $absensiModel;
    protected $kelasModel;

    public function __construct()
    {
        $this->absensiModel = new AbsensiModel();
        $this->kelasModel = new KelasModel();
    }

    public function absensi()
    {
        $id_guru = session()->get('id_user') ?? 1; // Dummy 1 for testing
        $bulan = $this->request->getGet('bulan') ?: date('m');
        $tahun = $this->request->getGet('tahun') ?: date('Y');
        $kategori = $this->request->getGet('kategori') ?: null;

        $rekap = $this->absensiModel->getRekapAbsensi($bulan, $tahun, $kategori, $id_guru);
        $listKategori = $this->kelasModel->select('kategori_tingkat')->distinct()->findAll();

        $data = [
            'title'        => 'Rekap Absensi Saya',
            'rekap'        => $rekap,
            'bulan'        => $bulan,
            'tahun'        => $tahun,
            'sel_kategori' => $kategori,
            'listKategori' => $listKategori
        ];

        return view('guru/report/absensi', $data);
    }

    public function excel()
    {
        $id_guru = session()->get('id_user') ?? 1;
        $bulan = $this->request->getGet('bulan') ?: date('m');
        $tahun = $this->request->getGet('tahun') ?: date('Y');
        $kategori = $this->request->getGet('kategori') ?: null;

        $rekap = $this->absensiModel->getRekapAbsensi($bulan, $tahun, $kategori, $id_guru);
        
        $filename = "Rekap_Absensi_Guru_{$bulan}_{$tahun}.xls";
        
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        
        echo view('Admin/report/absensi_excel', ['rekap' => $rekap, 'bulan' => $bulan, 'tahun' => $tahun]);
        exit;
    }
}
