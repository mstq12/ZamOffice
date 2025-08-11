<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->group('api', 
// ['filter' => 'auth'], 
function($routes) {
    $routes->options('barang', 'BarangController::options');
    $routes->options('barang/(:segment)', 'BarangController::options');
    $routes->options('barang/addstok/(:segment)', 'BarangController::options');
    $routes->options('barang/mass-upload/(:segment)', 'BarangController::options');
    $routes->get('barang', 'BarangController::index');       // GET semua barang
    // $routes->get('barang/error-file/(:segment)', 'BarangController::downloadErrorFile/$1');
    $routes->get('barang/error-file', 'BarangController::downloadErrorFile');
    $routes->get('barang/(:num)', 'BarangController::show/$1');  // GET barang by ID
    $routes->post('barang', 'BarangController::create');     // POST tambah barang
    $routes->put('barang/(:num)', 'BarangController::update/$1');  // PUT update barang
    $routes->put('barang/addstok/(:num)', 'BarangController::addStok/$1');
    $routes->post('barang/mass-upload', 'BarangController::massUpload/$1');
    $routes->delete('barang/(:num)', 'BarangController::delete/$1');

    
    // CRUD Karyawan
    $routes->options('karyawan', 'KaryawanController::index');
    $routes->options('karyawan/(:segment)', 'KaryawanController::options');
    $routes->get('karyawan', 'KaryawanController::index');
    $routes->get('karyawan/(:num)', 'KaryawanController::show/$1');
    $routes->post('karyawan', 'KaryawanController::create');
    $routes->put('karyawan/(:num)', 'KaryawanController::update/$1');
    $routes->delete('karyawan/(:num)', 'KaryawanController::delete/$1');
    
    // CRUD Kategori
    $routes->options('kategori', 'KategoriController::index');
    $routes->options('kategori/(:segment)', 'KategoriController::options');
    $routes->get('kategori', 'KategoriController::index');
    $routes->get('kategori/(:num)', 'KategoriController::show/$1');
    $routes->post('kategori', 'KategoriController::create');
    $routes->put('kategori/(:num)', 'KategoriController::update/$1');
    $routes->delete('kategori/(:num)', 'KategoriController::delete/$1');
    
    // CRUD Transaksi
    $routes->post('transaksi', 'TransaksiController::create');
    $routes->get('transaksi', 'TransaksiController::index');
    $routes->options('transaksi', 'TransaksiController::index');
    $routes->options('transaksi/(:segment)', 'TransaksiController::options');
    $routes->options('transaksi/soft-delete/(:segment)', 'TransaksiController::options');
    $routes->get('transaksi', 'TransaksiController::index');
    $routes->get('transaksi/(:segment)', 'TransaksiController::show/$1');
    $routes->put('transaksi/(:segment)', 'TransaksiController::update/$1');
    // $routes->delete('transaksi/soft-delete/(:num)', 'TransaksiController::softDelete/$1');
    $routes->put('transaksi/soft-delete/(:num)', 'TransaksiController::softDelete/$1');
    
    // CRUD KeluarMasukBarang
    $routes->get('keluarmasukbarang', 'KeluarMasukBarangController::index');
    $routes->get('keluarmasukbarang/(:segment)', 'KeluarMasukBarangController::show/$1');

    $routes->post('keluarmasukbarang', 'KeluarMasukBarangController::create');
    $routes->options('keluarmasukbarang', 'KeluarMasukBarangController::index');
    $routes->options('keluarmasukbarang/(:segment)', 'KeluarMasukBarangController::options');
    $routes->options('keluarmasukbarang/soft-delete/(:segment)', 'KeluarMasukBarangController::options');
    $routes->post('keluarmasukbarang', 'KeluarMasukBarangController::create');
    $routes->put('keluarmasukbarang/(:segment)', 'KeluarMasukBarangController::update/$1');
    // $routes->delete('keluarmasukbarang/soft-delete/(:num)', 'KeluarMasukBarangController::softDelete/$1');
    $routes->put('keluarmasukbarang/soft-delete/(:num)', 'KeluarMasukBarangController::softDelete/$1');

    
    // CRUD Home
    $routes->options('metrics', 'HomeController::index');
    $routes->options('metrics/(:segment)', 'HomeController::options');
    $routes->get('metrics', 'HomeController::getMetrics');


    // CRUD Laporan
    $routes->options('laporan', 'LaporanController::index');
    $routes->options('laporan/(:segment)', 'LaporanController::options');
    $routes->get('laporan', 'LaporanController::index');
    $routes->get('laporan/(:num)', 'LaporanController::show/$1');
    $routes->post('laporan/refreshLaporan', 'LaporanController::refreshLaporan');
    $routes->post('laporan', 'LaporanController::create');
    $routes->put('laporan/(:num)', 'LaporanController::update/$1');
    $routes->delete('laporan/(:num)', 'LaporanController::delete/$1');
    
    // CRUD Absensi
    $routes->options('absensi', 'AbsensiController::index');
    $routes->options('absensi/(:segment)', 'AbsensiController::options');
    $routes->get('absensi', 'AbsensiController::index');
    $routes->get('absensi/(:num)', 'AbsensiController::show/$1');
    $routes->get('absensi/hari-ini', 'AbsensiController::getTodayAbsensi');
    $routes->post('absensi', 'AbsensiController::create');
    $routes->post('absensi/absen', 'AbsensiController::absen');
    $routes->put('absensi/(:num)', 'AbsensiController::update/$1');
    $routes->delete('absensi/(:num)', 'AbsensiController::delete/$1');
    
    // CRUD Jasa
    $routes->options('jasa', 'JasaController::options');
    $routes->options('jasa/(:segment)', 'JasaController::options');
    $routes->options('jasa/mass-upload/(:segment)', 'JasaController::options');
    $routes->get('jasa', 'JasaController::index');       // GET semua jasa
    $routes->get('jasa/(:num)', 'JasaController::show/$1');  // GET jasa by ID
    $routes->post('jasa', 'JasaController::create');     // POST tambah jasa
    $routes->post('jasa/mass-upload', 'JasaController::massUpload/$1');
    
    $routes->put('jasa/(:num)', 'JasaController::update/$1');  // PUT update jasa
    $routes->delete('jasa/(:num)', 'JasaController::delete/$1');
    
    // CRUD Signin
    $routes->options('signin', 'SigninController::options');
    $routes->post('signin', 'SigninController::signin');     // POST tambah signin
    

     // Routes untuk Pengeluaran
     $routes->options('pengeluaran', 'PengeluaranController::options');
     $routes->options('pengeluaran/(:segment)', 'PengeluaranController::options');
     $routes->options('pengeluaran/mass-upload', 'PengeluaranController::options');  
     $routes->get('pengeluaran', 'PengeluaranController::index');   
     $routes->get('pengeluaran/(:num)', 'PengeluaranController::show/$1');  
     $routes->post('pengeluaran', 'PengeluaranController::create');    
     $routes->put('pengeluaran/(:num)', 'PengeluaranController::update/$1');  
     $routes->post('pengeluaran/mass-upload', 'PengeluaranController::massUpload');  
     $routes->delete('pengeluaran/(:num)', 'PengeluaranController::delete/$1'); 
 

});

