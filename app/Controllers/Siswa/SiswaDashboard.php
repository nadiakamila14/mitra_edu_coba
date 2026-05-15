<?php

namespace App\Controllers\Siswa;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\Siswa\PendaftaranModel;

class SiswaDashboard extends BaseController
{
    public function index()
    {
        // ======================================================================
        // [BYPASS LOGIN] - UNTUK KAMU TESTING SEKARANG
        // Paksa sistem menganggap user ID 1 yang sedang login
        // ======================================================================
        $idSiswa = 1; 

        // ======================================================================
        // [FITUR LOGIN ASLI] 
        // Hapus tanda komen (//) di bawah ini jika fitur login sudah digabung
        // ======================================================================
        /*
        $idSiswa = session()->get('id_user');
        $role   = session()->get('role');

        if (!$idSiswa) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if ($role !== 'siswa') {
            return redirect()->to('/login')->with('error', 'Akses ini hanya untuk akun siswa.');
        }
            
        $idSiswa = $idUser;
        */

        $userModel = new UserModel();
        $pendaftaranModel = new PendaftaranModel();

        // Ambil data profil siswa dari database (tabel users)
        $userData = $userModel->find($idSiswa);

        // Ambil riwayat pendaftaran dengan JOIN ke tabel jadwal untuk mendapatkan info hari & jam
        $riwayatPendaftaran = $pendaftaranModel->select('pendaftaran.*, jadwal.hari, jadwal.jam_mulai, jadwal.jam_selesai, kelas.kategori_tingkat') // Select all from pendaftaran, plus jadwal and kelas details
            ->join('detail_jadwal', 'detail_jadwal.id_pendaftaran = pendaftaran.id_pendaftaran', 'left') // Join pendaftaran to detail_jadwal
            ->join('jadwal', 'jadwal.id_jadwal = detail_jadwal.id_jadwal', 'left') // Then join detail_jadwal to jadwal
            ->join('kelas', 'kelas.id_kelas = pendaftaran.id_kelas', 'left')
            ->where('id_siswa', $idSiswa)
            ->orderBy('pendaftaran.id_pendaftaran', 'DESC')
            ->findAll();

        // Ambil riwayat absensi dari database
        $db = \Config\Database::connect();
        $riwayatAbsensi = $db->table('absensi')
            ->select('absensi.*, kelas.kategori_tingkat, jadwal.jam_selesai')
            ->join('detail_jadwal', 'detail_jadwal.id_detail_jadwal = absensi.id_detail_jadwal', 'left')
            ->join('jadwal', 'jadwal.id_jadwal = detail_jadwal.id_jadwal', 'left')
            ->join('pendaftaran', 'pendaftaran.id_pendaftaran = detail_jadwal.id_pendaftaran', 'left')
            ->join('kelas', 'kelas.id_kelas = pendaftaran.id_kelas', 'left')
            ->where('absensi.id_siswa', $idSiswa)
            ->orderBy('absensi.tanggal_pertemuan', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        // Logika Auto-Alfa & Status Belum Absen
        $currentTime = date('H:i:s');
        $currentDate = date('Y-m-d');
        foreach ($riwayatAbsensi as &$ab) {
            if (empty($ab['status_kehadiran'])) {
                if ($currentDate > $ab['tanggal_pertemuan'] || 
                   ($currentDate == $ab['tanggal_pertemuan'] && $currentTime > $ab['jam_selesai'])) {
                    $ab['status_kehadiran'] = 'Alfa';
                } else {
                    $ab['status_kehadiran'] = 'Belum Absen';
                }
            }
        }
        unset($ab);

        // Logika Notifikasi Terbaru untuk Dashboard (Hanya yang terjadi hari ini)
        $notifList = [];
        foreach($riwayatPendaftaran as $p) {
            $notifList[] = [
                'judul'    => 'Status Pendaftaran',
                'pesan'    => ($p['status_pendaftaran'] == 'Aktif') ? 'Pendaftaran kursus kamu sudah diverifikasi dan aktif!' : 'Pendaftaran kamu sedang menunggu verifikasi admin.',
                'tipe'     => ($p['status_pendaftaran'] == 'Aktif') ? 'success' : 'warning',
                'raw_date' => $p['tanggal_daftar']
            ];
        }
        foreach($riwayatAbsensi as $a) {
            $notifList[] = [
                'judul'    => 'Absensi Masuk',
                'pesan'    => 'Kehadiran kamu pada tanggal ' . date('d M Y', strtotime($a['tanggal_pertemuan'])) . ' tercatat sebagai: ' . $a['status_kehadiran'],
                'tipe'     => 'info',
                'raw_date' => $a['tanggal_pertemuan']
            ];
        }
        // Urutkan berdasarkan tanggal terbaru
        usort($notifList, function($a, $b) {
            return strtotime($b['raw_date']) - strtotime($a['raw_date']);
        });

        $latestNotif = null;
        if (!empty($notifList) && $notifList[0]['raw_date'] == date('Y-m-d')) {
            $first = $notifList[0];
            $barColor = 'bg-blue-500';
            if($first['tipe'] == 'success') $barColor = 'bg-green-500';
            elseif($first['tipe'] == 'warning') $barColor = 'bg-yellow-400';
            $first['barColor'] = $barColor;
            $latestNotif = $first;
        }

        // Siapkan data untuk dikirim ke View
        $data = [
            'title'       => 'Dashboard Siswa',
            'user'        => $userData,
            'pendaftaran' => $riwayatPendaftaran,
            'absensi'     => $riwayatAbsensi,
            'latest_notif'=> $latestNotif
        ];

        // Tampilkan halaman view dashboard siswa yang tadi kita buat
        return view('siswa/dashboard', $data);
    }

    public function jadwal()
    {
        $idSiswa = 1; // Bypass ID untuk testing

        $userModel = new UserModel();
        $pendaftaranModel = new PendaftaranModel();

        $userData = $userModel->find($idSiswa);

        $riwayatPendaftaran = $pendaftaranModel->select('pendaftaran.*, jadwal.hari, jadwal.jam_mulai, jadwal.jam_selesai, kelas.kategori_tingkat')
            ->join('detail_jadwal', 'detail_jadwal.id_pendaftaran = pendaftaran.id_pendaftaran', 'left')
            ->join('jadwal', 'jadwal.id_jadwal = detail_jadwal.id_jadwal', 'left')
            ->join('kelas', 'kelas.id_kelas = pendaftaran.id_kelas', 'left')
            ->where('id_siswa', $idSiswa)
            ->orderBy('pendaftaran.id_pendaftaran', 'DESC')
            ->findAll();

        $data = [
            'title'       => 'Semua Jadwal Belajar',
            'user'        => $userData,
            'pendaftaran' => $riwayatPendaftaran
        ];

        return view('siswa/jadwal', $data);
    }

    public function absensi()
    {
        $idSiswa = 1; // Bypass ID untuk testing

        $userModel = new UserModel();
        $userData = $userModel->find($idSiswa);

        // Ambil seluruh riwayat absensi tanpa limit(5)
        $db = \Config\Database::connect();
        $riwayatAbsensi = $db->table('absensi')
            ->select('absensi.*, kelas.kategori_tingkat, jadwal.jam_selesai')
            ->join('detail_jadwal', 'detail_jadwal.id_detail_jadwal = absensi.id_detail_jadwal', 'left')
            ->join('jadwal', 'jadwal.id_jadwal = detail_jadwal.id_jadwal', 'left')
            ->join('pendaftaran', 'pendaftaran.id_pendaftaran = detail_jadwal.id_pendaftaran', 'left')
            ->join('kelas', 'kelas.id_kelas = pendaftaran.id_kelas', 'left')
            ->where('absensi.id_siswa', $idSiswa)
            ->orderBy('absensi.tanggal_pertemuan', 'DESC')
            ->get()->getResultArray();

        // Logika Auto-Alfa & Status Belum Absen
        $currentTime = date('H:i:s');
        $currentDate = date('Y-m-d');
        foreach ($riwayatAbsensi as &$ab) {
            if (empty($ab['status_kehadiran'])) {
                if ($currentDate > $ab['tanggal_pertemuan'] || 
                   ($currentDate == $ab['tanggal_pertemuan'] && $currentTime > $ab['jam_selesai'])) {
                    $ab['status_kehadiran'] = 'Alfa';
                } else {
                    $ab['status_kehadiran'] = 'Belum Absen';
                }
            }
        }
        unset($ab);

        $data = [
            'title'   => 'Riwayat Kehadiran',
            'user'    => $userData,
            'absensi' => $riwayatAbsensi
        ];

        return view('siswa/absensi', $data);
    }

    public function notifikasi()
    {
        $idSiswa = 1; // Bypass ID untuk testing

        $userModel = new UserModel();
        $pendaftaranModel = new PendaftaranModel();
        $db = \Config\Database::connect();

        $userData = $userModel->find($idSiswa);

        // 1. Ambil Notifikasi dari Pendaftaran
        $pendaftaran = $pendaftaranModel->where('id_siswa', $idSiswa)->findAll();
        
        // 2. Ambil Notifikasi dari Absensi
        $absensi = $db->table('absensi')
            ->where('id_siswa', $idSiswa)
            ->orderBy('tanggal_pertemuan', 'DESC')
            ->get()->getResultArray();

        // Simulasi penggabungan data menjadi list notifikasi
        $notifList = [];
        foreach($pendaftaran as $p) {
            $notifList[] = [
                'judul' => 'Status Pendaftaran',
                'pesan' => ($p['status_pendaftaran'] == 'Aktif') ? 'Pendaftaran kursus kamu sudah diverifikasi dan aktif!' : 'Pendaftaran kamu sedang menunggu verifikasi admin.',
                'tipe'  => ($p['status_pendaftaran'] == 'Aktif') ? 'success' : 'warning',
                'waktu' => $p['tanggal_daftar']
            ];
        }
        foreach($absensi as $a) {
            $notifList[] = [
                'judul' => 'Absensi Masuk',
                'pesan' => 'Kehadiran kamu pada tanggal ' . date('d M Y', strtotime($a['tanggal_pertemuan'])) . ' tercatat sebagai: ' . $a['status_kehadiran'],
                'tipe'  => 'info',
                'waktu' => $a['tanggal_pertemuan']
            ];
        }

        $data = [
            'title'      => 'Notifikasi',
            'user'       => $userData,
            'notifikasi' => $notifList
        ];

        return view('siswa/notifikasi', $data);
    }
}