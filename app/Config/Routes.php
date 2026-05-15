<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Halaman Login
$routes->get('login', 'Auth::index');

// Proses Login & Logout
$routes->post('auth/login', 'Auth::login');
$routes->get('auth/logout', 'Auth::logout');
$routes->get('dashboard', 'Dashboard::index');

//PENDAFTARAN SISWA BARU 
$routes->get('pendaftaran', 'Siswa\Pendaftaran::index');
$routes->post('pendaftaran/store', 'Siswa\Pendaftaran::store');

// DASHBOARD SISWA
$routes->get('siswa/dashboard', 'Siswa\SiswaDashboard::index');
$routes->get('siswa/jadwal', 'Siswa\SiswaDashboard::jadwal');
$routes->get('siswa/absensi', 'Siswa\SiswaDashboard::absensi');
$routes->get('siswa/notifikasi', 'Siswa\SiswaDashboard::notifikasi');

//Admin List Data
$routes->group('admin', function($routes) {
    $routes->get('listdata', 'Admin\Listdata::index');
    $routes->post('listdata/store', 'Admin\Listdata::store');
    $routes->post('listdata/update/(:num)', 'Admin\Listdata::update/$1');
    $routes->get('listdata/delete/(:num)', 'Admin\Listdata::delete/$1');
    $routes->get('listdata/toggle/(:num)', 'Admin\Listdata::toggle/$1');
});

//Admin Jadwal
$routes->group('admin', function($routes) {
    $routes->get('jadwal', 'Admin\Jadwal::index');
    $routes->post('jadwal/store', 'Admin\Jadwal::store');
    $routes->post('jadwal/update/(:num)', 'Admin\Jadwal::update/$1');
    $routes->get('jadwal/delete/(:num)', 'Admin\Jadwal::delete/$1');
});

//Admin Kelas
$routes->group('admin', function($routes) {
    $routes->get('kelas', 'Admin\Kelas::index');
    $routes->post('kelas/store', 'Admin\Kelas::store');
    $routes->post('kelas/update/(:num)', 'Admin\Kelas::update/$1');
    $routes->get('kelas/delete/(:num)', 'Admin\Kelas::delete/$1');
});

// Admin Testimoni
$routes->group('admin', function($routes) {
    $routes->get('testimoni', 'Admin\Testimoni::index');
    $routes->post('testimoni/store', 'Admin\Testimoni::store');
    $routes->post('testimoni/update/(:num)', 'Admin\Testimoni::update/$1');
    $routes->get('testimoni/delete/(:num)', 'Admin\Testimoni::delete/$1');
});

// Guru Routes
$routes->group('guru', function($routes) {
    $routes->get('absensi', 'Guru\Absensi::index');
    $routes->get('absensi/input/(:num)', 'Guru\Absensi::input/$1');
    $routes->post('absensi/simpan', 'Guru\Absensi::simpan');

    // Guru Reports
    $routes->get('report/absensi', 'Guru\Report::absensi');
    $routes->get('report/absensi/excel', 'Guru\Report::excel');
});

