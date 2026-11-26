<?php

use App\Http\Controllers\api\UserController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\Auth\AdminAuthController;
use Illuminate\Support\Facades\Route;

// ==========================
// FRONTEND ROUTES
// ==========================

// Halaman Utama (Home)
Route::get('/', function () {
    return view('page.home');
})->name('home');

// Halaman Profile
Route::get('/profile', [MahasiswaController::class, 'index'])->name('profile');

// Halaman Projects
Route::get('/project', [ProjectController::class, 'index'])->name('project.index');
Route::get('/project/{id}', [ProjectController::class, 'show'])->name('project.show');

// Halaman About
Route::get('/about', function () {
    return view('page.about');
})->name('about');

// Halaman Mahasiswa
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);


// ==========================
// ADMIN AUTH ROUTES (Login & Logout)
// ==========================
// Mendukung akses lewat /login maupun /admin/login agar tidak 404
Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AdminAuthController::class, 'login']);

Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm']);
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');


// ==========================
// ADMIN DASHBOARD & CRUD ROUTES
// ==========================
Route::prefix('admin')->group(function () {
    // Halaman Utama Admin
    Route::get('/', function () {
        return view('admin.home');
    })->name('admin_dashboard');

    // Alternatif Dashboard Admin
    Route::get('/dashboard', function () {
        return view('admin.template');
    })->name('admin.dashboard');

    // Halaman Admin Users
    Route::get('/users', [UserController::class, 'viewUsers'])->name('admin.users');

    // Rute Cetak PDF (Diletakkan SEBELUM resource projects agar terbaca dengan benar)
    Route::get('/projects/pdf', [AdminProjectController::class, 'cetakPdf'])->name('admin.projects.pdf');

    // Resource CRUD untuk Admin Project
    Route::resource('projects', AdminProjectController::class);
});