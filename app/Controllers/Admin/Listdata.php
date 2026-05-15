<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Admin\ListdataModel;

class Listdata extends BaseController
{
   protected $adminModel;

    public function __construct() {
        $this->adminModel = new ListdataModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('keyword');
        $model = ($keyword) ? $this->adminModel->search($keyword) : $this->adminModel;

        // Group name 'admin_group' harus konsisten
        $data = [
            'title'   => 'Master Data Admin',
            'admins'  => $model->where('role', 'admin')->paginate(10, 'admin_group'),
            'pager'   => $this->adminModel->pager,
            'keyword' => $keyword
        ];

        if ($this->request->isAJAX()) {
            return view('Admin/listadmin', $data);
        }

        return view('Admin/listadmin', $data);
    }
    // ... method store, update, delete, toggle tetap sama ...
    public function store()
    {
        $this->adminModel->save([
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'email'        => $this->request->getPost('email'),
            'no_telepon'   => $this->request->getPost('no_telepon'),
            'alamat'       => $this->request->getPost('alamat'),
            'password'     => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'role'         => 'admin',
            'is_active'    => 1
        ]);
        return redirect()->to('/admin/listdata');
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
        if ($pass = $this->request->getPost('password')) {
            $data['password'] = password_hash($pass, PASSWORD_BCRYPT);
        }
        $this->adminModel->save($data);
        return redirect()->to('/admin/listdata');
    }

    public function delete($id) {
        $this->adminModel->delete($id);
        return redirect()->to('/admin/listdata');
    }

    public function toggle($id) {
        $admin = $this->adminModel->find($id);
        $this->adminModel->update($id, ['is_active' => !$admin['is_active']]);
        return redirect()->to('/admin/listdata');
    }
}