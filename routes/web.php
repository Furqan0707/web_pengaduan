<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PengaduanController;
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PengaturanController;

Route::get('/', function () {
    return view('home');
});

// Middleware Guest
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Middleware Auth
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Pengaduan
    Route::get('/aduan-masuk', [PengaduanController::class, 'masuk'])->name('aduan.masuk');
    Route::get('/sedang-diproses', [PengaduanController::class, 'diproses'])->name('aduan.diproses');
    Route::get('/selesai', [PengaduanController::class, 'selesai'])->name('aduan.selesai');
    Route::get('/semua-tiket', [PengaduanController::class, 'semua'])->name('aduan.semua');
    
    // Data Master
    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa');
    Route::get('/kategori', [MahasiswaController::class, 'kategori'])->name('kategori');
    Route::get('/prioritas', [MahasiswaController::class, 'prioritas'])->name('prioritas');
    
    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
    Route::get('/statistik', [LaporanController::class, 'statistik'])->name('statistik');
    Route::get('/export', [LaporanController::class, 'export'])->name('export');
    
    // Pengaturan
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan');
    Route::get('/template', [PengaturanController::class, 'template'])->name('template');
    Route::get('/notifikasi', [PengaturanController::class, 'notifikasi'])->name('notifikasi');
});

    Route::get('/test-view', function () {
        return view('test-view');
});

// Middleware Guest
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login']);
});

// Middleware Auth
    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
        Route::get('/dashboard', function () {
            return view('dashboard'); 
        })->name('dashboard');
});