<?php

use CodeIgniter\Router\RouteCollection;

/** 
 * @var RouteCollection $routes 
 */

// Route default (halaman beranda) 
$routes->get('/', 'Beranda::index');

// Route controller Demo 
$routes->get('demo', 'Demo::index');

// Route halaman tentang 
$routes->get('tentang', 'Beranda::tentang');

// Route dengan parameter numerik 
$routes->get('pengguna/(:num)', 'Beranda::pengguna/$1');

// Route halaman waktu 
$routes->get('waktu', 'Beranda::waktu');

// Halaman utama akademik
$routes->get('akademik', 'Akademik::index');

// Halaman daftar mata kuliah
$routes->get('akademik/matkul', 'Akademik::matkul');

// Halaman nilai dengan parameter NIM
$routes->get('akademik/nilai/(:any)', 'Akademik::nilai/$1');

// Route profil mahasiswa
$routes->get('profil', 'Profil::index');

// Route galeri
$routes->get('galeri', 'Galeri::index');
