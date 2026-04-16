<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Auth
$routes->get('/',      'Auth::login');
$routes->get('login',  'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('logout', 'Auth::logout');

// Protected Routes
$routes->group('', ['filter' => 'auth'], function($routes) {

    // Dashboard Admin
    $routes->get('dashboard', 'Dashboard::index');

    // Portal Peserta (POV Peserta)
    $routes->get('portal',             'Portal::index');
    $routes->get('portal/(:num)',      'Portal::dashboard/$1');
    $routes->get('portal/absensi',     'Portal::absensi');
    $routes->get('portal/jadwal',      'Portal::jadwal');
    $routes->get('portal/nilai',       'Portal::nilai');

    // Peserta
    $routes->get('peserta',               'Peserta::index');
    $routes->get('peserta/create',        'Peserta::create');
    $routes->post('peserta/store',        'Peserta::store');
    $routes->get('peserta/(:num)',        'Peserta::show/$1');
    $routes->get('peserta/edit/(:num)',   'Peserta::edit/$1');
    $routes->post('peserta/update/(:num)','Peserta::update/$1');
    $routes->get('peserta/delete/(:num)', 'Peserta::delete/$1');

    // Absensi
    $routes->get('absensi',          'Absensi::index');
    $routes->post('absensi/store',   'Absensi::store');
    $routes->get('absensi/rekap',    'Absensi::rekap');

    // Jadwal
    $routes->get('jadwal',                'Jadwal::index');
    $routes->post('jadwal/store',         'Jadwal::store');
    $routes->get('jadwal/delete/(:num)',  'Jadwal::delete/$1');

    // Penilaian
    $routes->get('penilaian',                  'Penilaian::index');
    $routes->get('penilaian/create/(:num)',    'Penilaian::create/$1');
    $routes->post('penilaian/store',           'Penilaian::store');
    $routes->get('penilaian/edit/(:num)',      'Penilaian::edit/$1');
    $routes->post('penilaian/update/(:num)',   'Penilaian::update/$1');
});