<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Cukup satu route ini untuk Landing Page Toko Beras
Route::get('/', function () {
    return view('welcome');
})->name('home');

// routes/web.php

Route::get('/produk', function () {
    return view('produk'); // Ini akan mencari file resources/views/produk.blade.php
})->name('produk.index');

Route::get('/tentang-kami', function () {
    return view('tentang-kami'); // Ini akan mencari file resources/views/tentang-kami.blade.php
})->name('tentang-kami.index');

Route::get('/cara-order', function () {
    return view('cara-order'); // Ini akan mencari file resources/views/cara-order.blade.php
})->name('cara-order.index');

Route::get('/kontak', function () {
    return view('kontak'); // Ini akan mencari file resources/views/kontak.blade.php
})->name('kontak.index');