<?php

use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

// Halaman Utama (Home)
Route::get('/', function () {
    return view('page.home');
});

// Halaman Profile
Route::get('/profile', function () {
    return view('page.profile');
});

// Halaman About
Route::get('/about', function () {
    return view('page.about');
});

// Halaman Mahasiswa (via Controller)
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);