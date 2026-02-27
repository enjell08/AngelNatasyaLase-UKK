<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.

$routes->get('/', 'Login::Login');
$routes->get('dashboard', 'Dashboard::index');

// ==========================
// ROUTE USER CRUD
// ==========================

// Tampilkan semua data
$routes->get('user', 'User::index');

// Form tambah
$routes->get('user/create', 'User::create');

// Proses simpan
$routes->post('user/store', 'User::store');

// Form edit
$routes->get('user/edit/(:num)', 'User::edit/$1');

// Proses update
$routes->post('user/update/(:num)', 'User::update/$1');

// Soft delete
$routes->get('user/delete/(:num)', 'User::delete/$1');

// ==========================
// ROUTE TRASH
// ==========================

// Lihat data terhapus
$routes->get('user/trash', 'User::trash');

// Restore
$routes->get('user/restore/(:num)', 'User::restore/$1');

// Hapus permanen
$routes->get('user/delete-permanent/(:num)', 'User::deletePermanent/$1');

// ==========================
// ROUTE TARIF
// ==========================
$routes->get('tarif', 'Tarif::index');
$routes->get('tarif/create', 'Tarif::create');
$routes->post('tarif/store', 'Tarif::store');
$routes->get('tarif/edit/(:num)', 'Tarif::edit/$1');
$routes->post('tarif/update/(:num)', 'Tarif::update/$1');
$routes->get('tarif/delete/(:num)', 'Tarif::delete/$1');

// ==========================
// ROUTE AREA PARKIR
// ==========================
$routes->get('area', 'Area::index');
$routes->get('area/create', 'Area::create');
$routes->post('area/store', 'Area::store');
$routes->get('area/edit/(:num)', 'Area::edit/$1');
$routes->post('area/update/(:num)', 'Area::update/$1');
$routes->get('area/delete/(:num)', 'Area::delete/$1');

// ==========================
// ROUTE KENDARAAN
// ==========================
$routes->get('kendaraan', 'Kendaraan::index');
$routes->get('kendaraan/create', 'Kendaraan::create');
$routes->post('kendaraan/store', 'Kendaraan::store');
$routes->get('kendaraan/edit/(:num)', 'Kendaraan::edit/$1');
$routes->post('kendaraan/update/(:num)', 'Kendaraan::update/$1');
$routes->get('kendaraan/delete/(:num)', 'Kendaraan::delete/$1');

$routes->get('kendaraan/trash', 'Kendaraan::trash');
$routes->get('kendaraan/restore/(:num)', 'Kendaraan::restore/$1');
$routes->get('kendaraan/delete-permanent/(:num)', 'Kendaraan::deletePermanent/$1');

$routes->get('parkir/masuk', 'Parkir::masukForm');
$routes->post('parkir/masuk', 'Parkir::masuk');

$routes->get('parkir/aktif', 'Parkir::aktif');
$routes->get('parkir/keluar/(:num)', 'Parkir::keluar/$1');

$routes->get('parkir/bayar/(:num)', 'Parkir::bayar/$1');
$routes->get('parkir/struk/(:num)', 'Parkir::struk/$1');

$routes->get('/laporan', 'Laporan::index');
$routes->post('/laporan/filter', 'Laporan::filter');
$routes->get('/laporan/exportPdf', 'Laporan::exportPdf');
$routes->get('/laporan/exportExcel', 'Laporan::exportExcel');
/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
