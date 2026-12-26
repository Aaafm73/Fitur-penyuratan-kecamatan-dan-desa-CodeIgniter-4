<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

// 1. Halaman Utama Kecamatan
$routes->get('/home', 'Home::index');

// 2. Halaman Dinamis & SEO per Desa
$routes->get('desa/(:segment)', 'Home::desa/$1');

//  Proses Penyimpnan Form Pengajuan Surat Warga
$routes->post('ajukan', 'home::simpanPengajuan');

//  Halaman PelacakanStatus Resi Warga
$routes->get('lacak', 'Home::lacak');

// Route Autentikasi staf
$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::prosesLogin');
$routes->get('logout', 'Auth::logout');

// Route Dahsboard
$routes->get('operator/dashboard', 'Operator\Dashboard::index', ['filter' => 'auth:operator_desa']);
$routes->get('kecamatan/dashboard', 'Kecamatan\Dashboard::index', ['filter' => 'auth:admin_kecamatan,superadmin']);

// Route Proses Operator Desa
$routes->get('operator/detail/(:segment)', 'Operator\Dashboard::detail/$1', ['filter' => 'auth:operator_desa']);
$routes->post('operator/proses/(:segment)', 'Operator\Dashboard::proses/$1', ['filter' => 'auth:operator_desa']);

// Route Proses Kecamatan
$routes->get('kecamatan/detail/(:segment)', 'Kecamatan\Dashboard::detail/$1', ['filter' => 'auth:admin_kecamatan,superadmin']);
$routes->post('kecamatan/proses/(:segment)', 'Kecamatan\Dashboard::proses/$1', ['filter' => 'auth:admin_kecamatan,superadmin']);

// cetak suratnya
$routes->get('cetak/(:segment)', 'Home::cetakSurat/$1');

// Rute Aman Membuka Lampiran KTP/KK (Hanya Staf Login yang Bisa Akses)
$routes->get('berkas/lihat/(:segment)', 'Home::lihatBerkas/$1', ['filter' => 'auth:operator_desa,admin_kecamatan,superadmin']);

// Route buat revisi berkas pengajuan
$routes->get('revisi/(:segment)', 'Home::revisi/$1');
