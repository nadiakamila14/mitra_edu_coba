<?php

namespace App\Controllers\Siswa;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\Siswa\PendaftaranModel;
use App\Models\Siswa\DetailJadwalModel; // Import model baru
use App\Models\PembayaranModel;
use CodeIgniter\Controller;

class Pendaftaran extends BaseController
{
    /**
     * Menampilkan halaman form pendaftaran multi-step (View formpendaftaran)
     */
    public function index()
    {
        $kelasModel = new \App\Models\Admin\KelasModel();
        $jadwalModel = new \App\Models\Admin\JadwalModel();

        $data = [
            'kelas'  => $kelasModel->findAll(),
            'jadwal' => $jadwalModel->findAll(),
            'current_step' => $this->request->getGet('step') ?? 1
        ];
        return view('siswa/formpendaftaran', $data);
    }

   public function store()
{
    // Cek apakah user sudah login (Ambil ID dari session)
    $idSiswa = 1;
    /*
    $idSiswa = session()->get('id_user'); 
    $role   = session()->get('role');

    // Jika belum login, tendang balik ke halaman login
    if (!$idUser || $role !== 'siswa') {
        return redirect()->to('/login')->with('error', 'Akses ditolak! Anda harus login terlebih dahulu untuk mendaftar.');
    }
        */

    $userModel = new UserModel();
    $pendaftaranModel = new PendaftaranModel();
    $detailJadwalModel = new DetailJadwalModel(); // Inisialisasi model baru
    $pembayaranModel = new PembayaranModel();

    // 1. Validasi
    $rules = [
        'nama_lengkap'   => 'required',
        'tanggal_lahir'  => 'required',
        'no_telepon'     => 'required',
        'alamat'         => 'required',
        'jenjang'        => 'required',
        'total_final'    => 'required',
        'bukti_transfer' => 'uploaded[bukti_transfer]|max_size[bukti_transfer,2048]'
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('error', 'Data tidak valid atau file bukti transfer salah.');
    }

    $db = \Config\Database::connect();
    $db->transStart();

    // 2. UPDATE data user yang sedang login (TIDAK ADA LAGI URUSAN SAMA PASSWORD)
    $userData = [
        'nama_lengkap'  => $this->request->getPost('nama_lengkap'),
        'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
        'no_telepon'    => $this->request->getPost('no_telepon'),
        'alamat'        => $this->request->getPost('alamat')
    ];
    // Gunakan fungsi update() berdasarkan ID user yang login
    $userModel->update($idSiswa, $userData); 

    // 3. Simpan ke tabel 'pendaftaran'
    $pendaftaranData = [
        'id_siswa'           => $idSiswa,
        'id_kelas'           => $this->request->getPost('jenjang'),
        'tanggal_daftar'     => date('Y-m-d'),
        'status_pendaftaran' => 'Menunggu ACC',
        'id_admin'           => null
    ];
    $pendaftaranModel->insert($pendaftaranData);
    $idPendaftaran = $pendaftaranModel->getInsertID();

    // 3.1. Simpan ke tabel 'detail_jadwal'
    $detailJadwalData = [
        'id_pendaftaran' => $idPendaftaran,
        'id_jadwal'      => $this->request->getPost('jam_sesi'), // ID Jadwal yang dipilih dari form
    ];
    $detailJadwalModel->insert($detailJadwalData);

    // 4. Proses Upload Bukti Pembayaran
    $file = $this->request->getFile('bukti_transfer');
    $fileName = $file->getRandomName();
    $file->move(FCPATH . 'uploads/pembayaran/', $fileName);

    // 5. Simpan ke tabel 'pembayaran'
    $pembayaranData = [
        'id_pendaftaran'     => $idPendaftaran,
        'tanggal_pembayaran' => date('Y-m-d H:i:s'),
        'nominal_bayar'      => $this->request->getPost('total_final'),
        'bukti_transfer'     => $fileName,
        'status_pembayaran'  => 'Menunggu Validasi',
        'id_admin'           => null
    ];
    $pembayaranModel->insert($pembayaranData);

    $db->transComplete();

    if ($db->transStatus() === false) {
        return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan data.');
    }

    return redirect()->to('/pendaftaran?step=4');
}
}