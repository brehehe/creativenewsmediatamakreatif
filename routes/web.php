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

Route::group(['middleware' => 'auth', 'namespace' => 'App\Http\Livewire\Admin'], function () {

    // Halaman Utama
    Route::get('/admin', \Admin\Admin::class);

    // Halaman Berita
    Route::get('/admin/berita/kategori', \News\Category::class);
    Route::get('/admin/berita/data', \News\Data::class);
    Route::get('/admin/berita/{slug}', \News\Detail::class);

    // Halaman Konfigurasi
    Route::get('/admin/konfigurasi/{slug}', \Configuration\Configuration::class); 

});

Route::group(['namespace' => 'App\Http\Livewire\Main'], function () {

    // Halaman Utama
    Route::get('/', \Main\Index::class);

    // Halaman Berita
    Route::get('/berita/{slug}', \News\Detail::class);

    // Halaman Kategori
    Route::get('/berita/kategori/{slug}', \Category\Category::class);

    // Halaman Pencarian
    Route::get('/berita', \News\Data::class);

});

// Storage Link
Route::get('/storagelink', function () {
    Artisan::call('storage:link');
});