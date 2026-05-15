<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Admin\JadwalModel;

class Jadwal extends BaseController
{
    protected $jadwalModel;

    public function __construct()
    {
        $this->jadwalModel = new JadwalModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('keyword');
        $model = ($keyword) ? $this->jadwalModel->search($keyword) : $this->jadwalModel;

        // Group name 'admin_group' harus konsisten
        $data = [
            'title'   => 'Master Data Jadwal',
            'jadwal'  => $model->paginate(10, 'jadwal_group'),
            'pager'   => $this->jadwalModel->pager,
            'keyword' => $keyword
        ];

        if ($this->request->isAJAX()) {
            return view('Admin/listjadwal', $data);
        }

        return view('Admin/listjadwal', $data);
    }
    public function store()
    {
    $lastData = $this->jadwalModel->selectMax('id_jadwal')->first();
    
    // Pastikan hasil dari DB diubah dulu ke integer sebelum dijumlahkan
    $lastIdValue = isset($lastData['id_jadwal']) ? (int)$lastData['id_jadwal'] : 0;
    $newId = $lastIdValue + 1;
        $this->jadwalModel->insert([
            'id_jadwal'    => $newId,
            'jenis_paket'  => $this->request->getPost('jenis_paket'),
            'hari'         => $this->request->getPost('hari'),
            'jam_mulai'    => $this->request->getPost('jam_mulai'),
            'jam_selesai'  => $this->request->getPost('jam_selesai'),
            'kuota_slot'   => $this->request->getPost('kuota_slot'),
        ]);

        return redirect()->to(base_url('admin/jadwal'))->with('success', 'Jadwal berhasil disimpan');
    }

    public function update($id)
    {
        $this->jadwalModel->update($id, [
            'jenis_paket'  => $this->request->getPost('jenis_paket'),
            'hari'         => $this->request->getPost('hari'),
            'jam_mulai'    => $this->request->getPost('jam_mulai'),
            'jam_selesai'  => $this->request->getPost('jam_selesai'),
            'kuota_slot'   => $this->request->getPost('kuota_slot'),
        ]);

        return redirect()->to(base_url('admin/jadwal'))->with('success', 'Jadwal berhasil diperbarui');
    }

    public function delete($id)
    {
        $this->jadwalModel->delete($id);
        return redirect()->to(base_url('admin/jadwal'))->with('success', 'Jadwal berhasil dihapus');
    }
}