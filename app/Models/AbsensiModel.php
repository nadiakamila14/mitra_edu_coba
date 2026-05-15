<?php

namespace App\Models;

use CodeIgniter\Model;

class AbsensiModel extends Model
{
    protected $table = 'absensi';
    protected $primaryKey = 'id_absensi';
    protected $allowedFields = ['id_siswa', 'id_detail_jadwal', 'tanggal_pertemuan', 'status_kehadiran', 'id_admin'];

    // Mendapatkan daftar siswa berdasarkan jadwal tertentu
    public function getSiswaByJadwal($id_jadwal)
    {
        return $this->db->table('detail_jadwal')
            ->join('pendaftaran', 'pendaftaran.id_pendaftaran = detail_jadwal.id_pendaftaran')
            ->join('users', 'users.id_user = pendaftaran.id_siswa')
            ->join('kelas', 'kelas.id_kelas = pendaftaran.id_kelas')
            ->where('detail_jadwal.id_jadwal', $id_jadwal)
            ->where('pendaftaran.status_pendaftaran', 'Disetujui')
            ->select('users.id_user, users.nama_lengkap, detail_jadwal.id_detail_jadwal, kelas.kategori_tingkat as nama_program')
            ->get()->getResultArray();
    }
    // Mendapatkan rekapitulasi absensi bulanan
    public function getRekapAbsensi($bulan, $tahun, $kategori = null, $id_guru = null)
    {
        $builder = $this->db->table('absensi a')
            ->join('users u', 'u.id_user = a.id_siswa')
            ->join('detail_jadwal dj', 'dj.id_detail_jadwal = a.id_detail_jadwal')
            ->join('jadwal j', 'j.id_jadwal = dj.id_jadwal')
            ->join('pendaftaran p', 'p.id_pendaftaran = dj.id_pendaftaran')
            ->join('kelas k', 'k.id_kelas = p.id_kelas')
            ->where('MONTH(a.tanggal_pertemuan)', $bulan)
            ->where('YEAR(a.tanggal_pertemuan)', $tahun)
            ->select('
                u.nama_lengkap, 
                k.kategori_tingkat,
                SUM(CASE WHEN a.status_kehadiran = "Hadir" THEN 1 ELSE 0 END) as total_hadir,
                SUM(CASE WHEN a.status_kehadiran = "Sakit" THEN 1 ELSE 0 END) as total_sakit,
                SUM(CASE WHEN a.status_kehadiran = "Izin" THEN 1 ELSE 0 END) as total_izin,
                SUM(CASE WHEN a.status_kehadiran = "Alpha" THEN 1 ELSE 0 END) as total_alpha,
                COUNT(a.id_absensi) as total_pertemuan
            ')
            ->groupBy('u.id_user, k.id_kelas');

        if ($kategori) {
            $builder->where('k.kategori_tingkat', $kategori);
        }

        if ($id_guru) {
            $builder->where('j.id_guru', $id_guru);
        }

        return $builder->get()->getResultArray();
    }
}