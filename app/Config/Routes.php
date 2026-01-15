<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ============================================
// PUBLIC ROUTES (Guest)
// ============================================
$routes->get('/db', 'TestDb::index');
$routes->get('/', 'Auth::login');
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::attemptLogin');

$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::saveRegister');

$routes->get('/logout', 'Auth::logout');

// ============================================
// USER ROUTES
// ============================================
$routes->get('/dashboard', 'Dashboard::index');
// Informasi Route
$routes->get('/informasi', 'Informasi::index');


// Alamat Management
$routes->group('alamat', function ($routes) {
    $routes->get('/', 'Alamat::index');
    $routes->post('store', 'Alamat::store');
    $routes->get('edit/(:num)', 'Alamat::edit/$1');
    $routes->post('update/(:num)', 'Alamat::update/$1');
    $routes->get('delete/(:num)', 'Alamat::delete/$1');
    $routes->get('detail/(:num)', 'Alamat::showDetail/$1');
});

// Laporan Management
$routes->group('laporan', function ($routes) {
    $routes->get('/', 'Laporan::index');
    $routes->get('riwayat', 'Laporan::riwayat'); // ← Tambah ini
    $routes->get('tambah', 'Laporan::tambah');
    $routes->post('simpan', 'Laporan::simpan');
    $routes->get('edit/(:num)', 'Laporan::edit/$1');
    $routes->post('update/(:num)', 'Laporan::update/$1');
    $routes->get('delete/(:num)', 'Laporan::delete/$1');
    $routes->get('detail/(:num)', 'Laporan::detail/$1');
});


// Profil User
$routes->group('profil', function ($routes) {
    $routes->get('/', 'Profil::index');
    $routes->post('update', 'Profil::update');
    $routes->post('updatePassword', 'Profil::updatePassword');
});

// ============================================
// ADMIN ROUTES
// ============================================
$routes->group('admin', function ($routes) {
    $routes->get('dashboard', 'Admin::dashboard');
    $routes->get('riwayat', 'Admin::riwayat');
    
    // User Management
    $routes->get('user', 'Admin::userList');
    $routes->get('user/detail/(:num)', 'Admin::userDetail/$1');
    
    // Profil Admin
    $routes->get('profil', 'Admin::profil');
    $routes->post('profil/update', 'Admin::profilUpdate');
    $routes->post('profil/updatePassword', 'Admin::profilUpdatePassword');
    
    // Laporan Actions
    $routes->get('prosesLaporan/(:num)', 'Admin::prosesLaporan/$1');
    $routes->get('selesaikanLaporan/(:num)', 'Admin::selesaikanLaporan/$1');
    $routes->get('detailLaporan/(:num)', 'Admin::detailLaporan/$1');

    $routes->get('informasi', 'Admin::informasi');
    $routes->post('informasi/update', 'Admin::informasiUpdate');
});



// ============================================
// AUTO ROUTE (Fallback - disable di production!)
// ============================================
$routes->setAutoRoute(false);
