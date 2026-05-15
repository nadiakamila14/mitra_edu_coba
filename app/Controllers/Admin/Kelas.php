<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Admin\KelasModel;

class Kelas extends BaseController
{
    protected $kelasModel;

    public function __construct()
    {
        $this->kelasModel = new KelasModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('keyword');
        $model = ($keyword) ? $this->kelasModel->search($keyword) : $this->kelasModel;

        $data = [
            'title'   => 'Master Data Kelas',
            'kelas'   => $model->paginate(10, 'kelas_group'),
            'pager'   => $this->kelasModel->pager,
            'keyword' => $keyword
        ];

        if ($this->request->isAJAX()) {
            return view('Admin/listkelas', $data);
        }

        return view('Admin/listkelas', $data);
    }

    public function store()
    {
        $this->kelasModel->save([
            'kategori_tingkat' => $this->request->getPost('kategori_tingkat'),
            'deskripsi'        => $this->request->getPost('deskripsi'),
            'harga_kelas'      => $this->request->getPost('harga_kelas'),
        ]);

        return redirect()->to(base_url('admin/kelas'))->with('success', 'Data kelas berhasil disimpan');
    }

    public function update($id)
    {
        $this->kelasModel->update($id, [
            'kategori_tingkat' => $this->request->getPost('kategori_tingkat'),
            'deskripsi'        => $this->request->getPost('deskripsi'),
            'harga_kelas'      => $this->request->getPost('harga_kelas'),
        ]);

        return redirect()->to(base_url('admin/kelas'))->with('success', 'Data kelas berhasil diperbarui');
    }

    public function delete($id)
    {
        $this->kelasModel->delete($id);
        return redirect()->to(base_url('admin/kelas'))->with('success', 'Data kelas berhasil dihapus');
    }
}