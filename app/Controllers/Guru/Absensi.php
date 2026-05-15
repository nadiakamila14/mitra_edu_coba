<?php

namespace App\Controllers\Guru;

use App\Controllers\BaseController;
use App\Models\AbsensiModel;
use App\Models\Admin\JadwalModel;

class Absensi extends BaseController
{
    protected $absensiModel;
    protected $jadwalModel;

    public function __construct()
    {
        $this->absensiModel = new AbsensiModel();
        $this->jadwalModel = new JadwalModel();
    }

    // Menampilkan daftar jadwal yang tersedia untuk diabsen
    public function index()
    {
        // Untuk sementara (tanpa login), tampilkan semua jadwal aktif
        $data = [
            'title'  => 'Daftar Seluruh Jadwal',
            'jadwal' => $this->jadwalModel->getJadwalAktif()
        ];
        return view('guru/absensi/index', $data);
    }

    // Menampilkan daftar siswa pada jadwal yang dipilih
    public function input($id_jadwal)
    {
        $siswa = $this->absensiModel->getSiswaByJadwal($id_jadwal);
        
        if (empty($siswa)) {
            return redirect()->to('/guru/absensi')->with('error', 'Belum ada siswa terdaftar di jadwal ini.');
        }

        $data = [
            'title'     => 'Input Absensi Siswa',
            'siswa'     => $siswa,
            'id_jadwal' => $id_jadwal,
            'tanggal'   => date('Y-m-d')
        ];

        return view('guru/absensi/input', $data);
    }

    // Menyimpan data absensi massal
    public function simpan()
    {
        $id_detail_jadwal = $this->request->getPost('id_detail_jadwal'); // Array
        $status = $this->request->getPost('status'); // Array
        $id_siswa = $this->request->getPost('id_siswa'); // Array
        $tanggal = $this->request->getPost('tanggal_pertemuan');
        
        // Gunakan session jika ada, jika tidak gunakan ID dummy (misal: 1) untuk pengetesan tanpa login
        $id_guru = session()->get('id_user') ?? 1;

        if (!$id_siswa || !is_array($id_siswa)) {
            return redirect()->to('/guru/absensi')->with('error', 'Data absensi tidak valid.');
        }

        foreach ($id_siswa as $key => $id) {
            $this->absensiModel->save([
                'id_siswa'          => $id,
                'id_detail_jadwal'  => $id_detail_jadwal[$key],
                'tanggal_pertemuan' => $tanggal,
                'status_kehadiran'  => $status[$id],
                'id_admin'          => $id_guru 
            ]);
        }

        return redirect()->to('/guru/absensi')->with('success', 'Absensi berhasil disimpan!');
    }
}
