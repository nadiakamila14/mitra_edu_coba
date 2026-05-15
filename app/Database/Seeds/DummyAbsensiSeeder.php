<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DummyAbsensiSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        // 1. Insert Guru (Admin/Guru dummy)
        if (!$db->table('users')->where('id_user', 1)->get()->getRow()) {
            $db->table('users')->insert([
                'id_user'      => 1,
                'nama_lengkap' => 'Budi Guru',
                'email'        => 'budi@example.com',
                'password'     => password_hash('123456', PASSWORD_DEFAULT),
                'role'         => 'guru'
            ]);
        }

        // 2. Insert Siswa
        $siswaIds = [2, 3, 4];
        $siswaNames = ['Andi Siswa', 'Siti Siswa', 'Riko Siswa'];
        $siswaEmails = ['andi@example.com', 'siti@example.com', 'riko@example.com'];

        foreach ($siswaIds as $index => $id) {
            if (!$db->table('users')->where('id_user', $id)->get()->getRow()) {
                $db->table('users')->insert([
                    'id_user'      => $id,
                    'nama_lengkap' => $siswaNames[$index],
                    'email'        => $siswaEmails[$index],
                    'password'     => password_hash('123456', PASSWORD_DEFAULT),
                    'role'         => 'siswa'
                ]);
            }
        }

        // 3. Insert Kelas
        if (!$db->table('kelas')->where('id_kelas', 1)->get()->getRow()) {
            $db->table('kelas')->insert([
                'id_kelas'         => 1,
                'kategori_tingkat' => 'SD',
                'deskripsi'        => 'Matematika Dasar',
                'harga_kelas'      => 150000
            ]);
        }

        // 4. Insert Jadwal
        if (!$db->table('jadwal')->where('id_jadwal', 1)->get()->getRow()) {
            $db->table('jadwal')->insert([
                'id_jadwal'   => 1,
                'jenis_paket' => 'Private',
                'hari'        => 'Senin',
                'jam_mulai'   => '08:00:00',
                'jam_selesai' => '10:00:00',
                'kuota_slot'  => 5,
                'id_guru'     => 1
            ]);
        }

        // 5. Insert Pendaftaran
        for ($i = 1; $i <= 3; $i++) {
            if (!$db->table('pendaftaran')->where('id_pendaftaran', $i)->get()->getRow()) {
                $db->table('pendaftaran')->insert([
                    'id_pendaftaran'     => $i,
                    'id_siswa'           => $i + 1,
                    'id_kelas'           => 1,
                    'status_pendaftaran' => 'Disetujui'
                ]);
            }
        }

        // 6. Insert Detail Jadwal
        for ($i = 1; $i <= 3; $i++) {
            if (!$db->table('detail_jadwal')->where('id_detail_jadwal', $i)->get()->getRow()) {
                $db->table('detail_jadwal')->insert([
                    'id_detail_jadwal' => $i,
                    'id_pendaftaran'   => $i,
                    'id_jadwal'        => 1
                ]);
            }
        }
    }
}

