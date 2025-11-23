<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Di sini Anda dapat mendaftarkan semua rute untuk aplikasi.
|
*/

// Rute GET bawaan (menampilkan versi Lumen)
$router->get('/', function () use ($router) {
    return $router->app->version();
});

// --- RUTE GET UNTUK HITUNG LUAS LINGKARAN ---
// Sekarang menggunakan GET agar bisa diakses di browser!
$router->get('/hitung-luas-lingkaran', 'LingkaranController@hitung');
