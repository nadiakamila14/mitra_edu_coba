<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class SiswaFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
        
        if (session()->get('role') !== 'siswa') {
            return redirect()->to('/login')->with('error', 'Akses ditolak! Halaman ini khusus Siswa.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}