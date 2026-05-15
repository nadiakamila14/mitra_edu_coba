<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Admin\TestimoniModel;

class Testimoni extends BaseController
{
    protected $testimoniModel;

    public function __construct()
    {
        $this->testimoniModel = new TestimoniModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('keyword');
        $model = ($keyword) ? $this->testimoniModel->search($keyword) : $this->testimoniModel;

        $data = [
            'title'     => 'Master Data Testimoni',
            'testimoni' => $model->paginate(10, 'testimoni_group'),
            'keyword'   => $keyword,
            'pager'     => $this->testimoniModel->pager
        ];

        if ($this->request->isAJAX()) {
            return view('admin/listtestimoni', $data);
        }

        return view('admin/listtestimoni', $data);
    }

    public function store()
    {
        $this->testimoniModel->save([
            'nama'         => $this->request->getPost('nama'),
            'universitas'  => $this->request->getPost('universitas'),
            'jurusan'      => $this->request->getPost('jurusan'),
            'asal_sekolah' => $this->request->getPost('asal_sekolah'),
            'deskripsi'    => $this->request->getPost('deskripsi'),
        ]);

        return redirect()->to(base_url('admin/testimoni'))->with('success', 'Data testimoni berhasil ditambahkan.');
    }

    public function update($id)
    {
        $this->testimoniModel->update($id, [
            'nama'         => $this->request->getPost('nama'),
            'universitas'  => $this->request->getPost('universitas'),
            'jurusan'      => $this->request->getPost('jurusan'),
            'asal_sekolah' => $this->request->getPost('asal_sekolah'),
            'deskripsi'    => $this->request->getPost('deskripsi'),
        ]);

        return redirect()->to(base_url('admin/testimoni'))->with('success', 'Data testimoni berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->testimoniModel->delete($id);
        return redirect()->to(base_url('admin/testimoni'))->with('success', 'Data testimoni berhasil dihapus.');
    }
}