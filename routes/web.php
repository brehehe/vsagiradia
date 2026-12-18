<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['namespace' => 'App\Http\Livewire\Auth'], function(){

    // Daftar
    // Route::get('/register', \Register::class);

    // Login
    Route::get('/login', \Login::class)->name('login');

});

Route::group(['middleware' => 'auth', 'namespace' => 'App\Http\Livewire\Admin\Superuser'], function () {

    // Halaman Utama
    Route::get('/superuser', \Dashboard\Dashboard::class);

    // Halaman Pelanggan
    Route::get('/superuser/pelanggan', \Pelanggan\Pelanggan::class);
    Route::get('/superuser/pelanggan/{id}', \Pelanggan\Detail::class);
    Route::get('/superuser/pelanggan/cerita/{id}', \Pelanggan\Cerita::class);
    Route::get('/superuser/pelanggan/cerita/{id}/{slug}', \Pelanggan\Detailcerita::class);

    // Halaman Pembayaran
    Route::get('/superuser/pembayaran', \Pembayaran\Pembayaran::class);

});

Route::group(['middleware' => 'auth', 'namespace' => 'App\Http\Livewire\Admin\User'], function () {

    // Halaman Utama
    Route::get('/admin', \Dashboard\Dashboard::class);

    // Halaman Momen
    Route::get('/admin/momen', \Momen\Momen::class);
    Route::get('/admin/momen/{slug}', \Momen\Detail::class);

    // Halaman File
    Route::get('/admin/filemanager/{unique}', \File\File::class);

    // Halaman Sampah
    Route::get('/admin/sampah', \Sampah\Sampah::class);

});

Route::group(['middleware' => 'auth', 'namespace' => 'App\Http\Livewire\Main'], function () {

    // Halaman Utama
    Route::get('/', \Main\Main::class);

    // Halaman Story
    Route::get('/stories', \Stories\All::class);
    // Route::get('/story/{$slug}', \Stories\Detail::class);

    // Halaman Gallery
    Route::get('/gallery', \Gallery\Gallery::class);

    // Halaman Upload
    Route::get('/upload', \Upload\Upload::class);

    // Halaman Specials
    // Route::get('/specials/undangan', \Specials\Undangan::class);

    // Halaman Contact
    Route::get('/contact', \Contact\Contact::class);

});