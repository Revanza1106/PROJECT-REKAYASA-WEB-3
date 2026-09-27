<?php

use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

// Halaman Utama (Home)
Route::get('/', function () {
    return view('page.home');
});

// Halaman Profile (Sekarang mengarah ke MahasiswaController)
Route::get('/profile', [MahasiswaController::class, 'index']);

// Halaman About
Route::get('/about', function () {
    return view('page.about');
});

// Halaman Mahasiswa (via Controller)
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);