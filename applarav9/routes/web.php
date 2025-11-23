<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProgdiController;
use App\Http\Controllers\PribadiController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('progdi', ProgdiController::class);
Route::resource('pribadi', PribadiController::class);
Route::resource('mahasiswa', MahasiswaController::class);

Route::get('/search', [MahasiswaController::class, 'search'])->name('search');

// Perbaikan route daftar mahasiswa
Route::get('/mahasiswa/daftar/{id_pribadi}', [MahasiswaController::class, 'daftar'])
    ->name('mahasiswa.daftar');

Route::get('/home', [HomeController::class, 'index'])->name('home');
