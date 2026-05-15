<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        // Jika sudah login, jangan kasih masuk ke halaman login lagi
        $role = session()->get('role');
        if ($role === 'admin') {
            return redirect()->to('/admin/dashboard');
        } elseif ($role === 'siswa' || $role === 'teacher') {
            return redirect()->to('/siswa/dashboard');
        }

        return view('login');
    }

    public function login()
    {
        $model = new UserModel();
        $session = session();

        // Ambil input dengan trim untuk membersihkan spasi di awal/akhir
        $email    = trim($this->request->getPost('email'));
        $password = trim($this->request->getPost('password'));

        // 1. Cari user berdasarkan email
        $user = $model->getUserByEmail($email);

        if ($user) {
            // Mendukung password_verify jika menggunakan hash, atau plain text jika belum migrasi
            $is_password_correct = password_verify($password, $user['password']) || ($password == $user['password']);
            
            if ($is_password_correct) {
                $sessionData = [
                    'id_user'      => $user['id_user'],
                    'nama_lengkap' => $user['nama_lengkap'],
                    'email'        => $user['email'],
                    'role'         => $user['role'],
                    'logged_in'    => true
                ];
                $session->set($sessionData);

                if ($user['role'] === 'admin') {
                    return redirect()->to('/admin/dashboard')->with('success', 'Login Berhasil!');
                } else {
                    return redirect()->to('/siswa/dashboard')->with('success', 'Login Berhasil!');
                }
            } else {
                return redirect()->back()->withInput()->with('error', 'Password yang kamu masukkan salah.');
            }
        } else {
            return redirect()->back()->withInput()->with('error', 'Akun tidak ditemukan.');
        }
    }

    public function logout()
    {
        session()->remove(['id_user', 'nama_lengkap', 'email', 'role', 'logged_in']);
        return redirect()->to('/login')->with('success', 'Berhasil keluar dari sistem.');
    }
}