<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel; // Menggunakan UserModel yang sudah ada

class Teacher extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('keyword');
        $model = ($keyword) ? $this->userModel->search($keyword) : $this->userModel;

        $data = [
            'title'   => 'Master Data Guru',
            'teachers'  => $model->where('role', 'teacher')->paginate(10, 'teacher_group'), // Filter berdasarkan role 'teacher'
            'pager'   => $this->userModel->pager,
            'keyword' => $keyword
        ];

        if ($this->request->isAJAX()) {
            return view('Admin/listteacher', $data);
        }

        return view('Admin/listteacher', $data);
    }

    public function store()
    {
        $this->userModel->save([
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'email'        => $this->request->getPost('email'),
            'no_telepon'   => $this->request->getPost('no_telepon'),
            'alamat'       => $this->request->getPost('alamat'),
            'password'     => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'role'         => 'teacher', // Otomatis set role menjadi 'teacher'
            'is_active'    => 1
        ]);
        return redirect()->to('/admin/teacher')->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function update($id)
    {
        $data = [
            'id_user'      => $id,
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'email'        => $this->request->getPost('email'),
            'no_telepon'   => $this->request->getPost('no_telepon'),
            'alamat'       => $this->request->getPost('alamat'),
        ];
        // Hanya perbarui password jika ada input baru
        if ($pass = $this->request->getPost('password')) {
            $data['password'] = password_hash($pass, PASSWORD_BCRYPT);
        }
        // Pastikan role tetap 'teacher' saat update
        $data['role'] = 'teacher';

        $this->userModel->save($data);
        return redirect()->to('/admin/teacher')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->userModel->delete($id);
        return redirect()->to('/admin/teacher')->with('success', 'Data guru berhasil dihapus.');
    }

    public function toggle($id)
    {
        $teacher = $this->userModel->find($id);
        if ($teacher && $teacher['role'] === 'teacher') { // Hanya izinkan toggle jika role-nya 'teacher'
            $this->userModel->update($id, ['is_active' => !$teacher['is_active']]);
            return redirect()->to('/admin/teacher')->with('success', 'Status guru berhasil diubah.');
        }
        return redirect()->to('/admin/teacher')->with('error', 'Gagal mengubah status guru.');
    }
}