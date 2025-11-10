<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Site\SiteController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Dokter\DashboardController as DokterDashboard;
use App\Http\Controllers\Perawat\DashboardController as PerawatDashboard;
use App\Http\Controllers\Resepsionis\DashboardController as ResepsionisDashboard;
use App\Http\Controllers\Pemilik\DashboardController as PemilikDashboard;
use App\Http\Controllers\{
    JenisHewanController,
    PemilikController,
    RasHewanController,
    KategoriController,
    KategoriKlinisController,
    KodeTindakanController,
    PetController,
    RoleController,
    UserController
};

// ============================================================================
// 🌐 PUBLIC ROUTES
// ============================================================================
Route::get('/', [SiteController::class, 'index'])->name('site.home');
Route::get('/home', [SiteController::class, 'index'])->name('home');

Route::get('/dokter_jaga', [SiteController::class, 'dokter_jaga'])->name('dokter_jaga');
Route::get('/layanan_umum', [SiteController::class, 'layanan_umum'])->name('layanan_umum');
Route::get('/instalasi_pendukung', [SiteController::class, 'instalasi_pendukung'])->name('instalasi_pendukung');
Route::get('/pendidikan', [SiteController::class, 'pendidikan'])->name('pendidikan');
Route::get('/penelitian', [SiteController::class, 'penelitian'])->name('penelitian');
Route::get('/tentang_kami', [SiteController::class, 'tentang_kami'])->name('tentang_kami');
Route::get('/pelatihan', [SiteController::class, 'pelatihan'])->name('pelatihan');
Route::get('/cek-koneksi', [SiteController::class, 'cekKoneksi'])->name('cekKoneksi');

// ============================================================================
// 🔐 AUTHENTICATION
// ============================================================================
Auth::routes();

// ============================================================================
// 🧑‍💻 ADMIN AREA
// ============================================================================
Route::middleware(['auth', 'isAdministrator'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // Master Data Routes
    Route::resource('jenis-hewan', JenisHewanController::class);
    Route::resource('pemilik', PemilikController::class);
    Route::resource('ras-hewan', RasHewanController::class);
    Route::resource('kategori', KategoriController::class);
    Route::resource('kategori-klinis', KategoriKlinisController::class);
    Route::resource('kode-tindakan', KodeTindakanController::class);
    Route::resource('pet', PetController::class);
    Route::resource('role', RoleController::class);
    Route::resource('user', UserController::class);
});

// ============================================================================
// 👩‍⚕️ DOKTER AREA
// ============================================================================
Route::middleware(['auth', 'isDokter'])->prefix('dokter')->name('dokter.')->group(function () {
    Route::get('/dashboard', [DokterDashboard::class, 'index'])->name('dashboard');
});

// ============================================================================
// 👨‍⚕️ PERAWAT AREA
// ============================================================================
Route::middleware(['auth', 'isPerawat'])->prefix('perawat')->name('perawat.')->group(function () {
    Route::get('/dashboard', [PerawatDashboard::class, 'index'])->name('dashboard');
});

// ============================================================================
// 👩‍💼 RESEPSIONIS AREA
// ============================================================================
Route::middleware(['auth', 'isResepsionis'])->prefix('resepsionis')->name('resepsionis.')->group(function () {
    Route::get('/dashboard', [ResepsionisDashboard::class, 'index'])->name('dashboard');
});

// ============================================================================
// 🐶 PEMILIK AREA
// ============================================================================
Route::middleware(['auth', 'isPemilik'])->prefix('pemilik')->name('pemilik.')->group(function () {
    Route::get('/dashboard', [PemilikDashboard::class, 'index'])->name('dashboard');
});
