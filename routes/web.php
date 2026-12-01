<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\HomeController;
use App\Models\Berita;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\GaleriController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::view('/profil', 'profil')->name('profil');

Route::get('/berita/{id}', function ($id) {
    return view('berita.detail', compact('id'));
})->name('berita.detail');

Route::get('/berita', function () {
    return view('berita.index');
})->name('berita.index');

Route::get('/admin/login', [AdminController::class, 'login'])
    ->name('admin.login');

Route::post('/admin/login', [AdminController::class, 'authenticate'])
    ->name('admin.authenticate');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('dashboard');

    Route::get('/berita', [BeritaController::class, 'index'])
        ->name('berita.index');

    Route::get('/berita/tambah', [BeritaController::class, 'create'])
        ->name('berita.create');

    Route::post('/berita', [BeritaController::class, 'store'])
        ->name('berita.store');

    Route::get('/berita/{berita}/edit', [BeritaController::class, 'edit'])
        ->name('berita.edit');

    Route::put('/berita/{berita}', [BeritaController::class, 'update'])
        ->name('berita.update');

    Route::delete('/berita/{berita}', [BeritaController::class, 'destroy'])
        ->name('berita.destroy');

    Route::resource('/agenda', AgendaController::class)
        ->except(['show']);

    Route::resource('/galeri', GaleriController::class)->except(['show']);

    Route::get('/{page}', [AdminController::class, 'page'])
    ->whereIn('page', [
        'profil',
        'kegiatan',
        'program',
        'ppdb',
        'pengaturan'
    ])
    ->name('page');

    Route::post('/logout', [AdminController::class, 'logout'])
        ->name('logout');
});