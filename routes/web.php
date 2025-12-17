<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Site\SiteController;
use App\Http\Controllers\Auth\LoginController;

// Dashboard Controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Dokter\DashboardController as DokterDashboard;
use App\Http\Controllers\Perawat\DashboardController as PerawatDashboard;
use App\Http\Controllers\Resepsionis\DashboardController as ResepsionisDashboard;
use App\Http\Controllers\Pemilik\DashboardController as PemilikDashboard;

// Admin Controllers
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\JenisHewanController;
use App\Http\Controllers\Admin\RasHewanController;
use App\Http\Controllers\Admin\PemilikController as AdminPemilikController;
use App\Http\Controllers\Admin\PetController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\KategoriKlinisController;
use App\Http\Controllers\Admin\KodeTindakanTerapiController;

// Dokter Controllers
use App\Http\Controllers\Dokter\PasienController;
use App\Http\Controllers\Dokter\RekamMedisController;
use App\Http\Controllers\Dokter\ProfilePetController as DokterProfileController; 

// Perawat Controllers
use App\Http\Controllers\Perawat\PasienMedisController;
use App\Http\Controllers\Perawat\ProfilController as PerawatProfilController;

// Resepsionis Controllers
use App\Http\Controllers\Resepsionis\ManajemenPasienController;
use App\Http\Controllers\Resepsionis\TemuDokterController;

// Pemilik Controllers
use App\Http\Controllers\Pemilik\ProfilePetController;
use App\Http\Controllers\Pemilik\ReservasiController;
use App\Http\Controllers\Pemilik\RekamMedisController as PemilikRekamMedisController;


/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', [SiteController::class, 'index'])->name('site.home');
Route::get('/home', [SiteController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'isAdministrator'])
    ->group(function () {

        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

        // --- MANAJEMEN USER ---
        Route::put('user/{user}/restore', [UserController::class, 'restore'])->name('user.restore')->withTrashed(); 
        Route::delete('user/{user}/forceDelete', [UserController::class, 'forceDelete'])->name('user.forceDelete')->withTrashed(); 
        Route::get('user/{user}/reset-password', [UserController::class, 'resetPassword'])->name('user.reset-password');
        Route::resource('user', UserController::class)->except(['show']);

        // --- MANAJEMEN ROLE ---
        Route::put('role/{role}/restore', [RoleController::class, 'restore'])->name('role.restore')->withTrashed(); 
        Route::delete('role/{role}/forceDelete', [RoleController::class, 'forceDelete'])->name('role.forceDelete')->withTrashed(); 
        Route::resource('role', RoleController::class)->except(['show']);

        // --- MANAJEMEN JENIS HEWAN ---
        Route::put('jenis_hewan/{jenis_hewan}/restore', [JenisHewanController::class, 'restore'])->name('jenis_hewan.restore')->withTrashed(); 
        Route::delete('jenis_hewan/{jenis_hewan}/forceDelete', [JenisHewanController::class, 'forceDelete'])->name('jenis_hewan.forceDelete')->withTrashed(); 
        Route::resource('jenis_hewan', JenisHewanController::class)->except(['show','create','edit']);

        // --- MANAJEMEN RAS HEWAN ---
        Route::put('ras_hewan/{ras_hewan}/restore', [RasHewanController::class, 'restore'])->name('ras_hewan.restore')->withTrashed(); 
        Route::delete('ras_hewan/{ras_hewan}/forceDelete', [RasHewanController::class, 'forceDelete'])->name('ras_hewan.forceDelete')->withTrashed(); 
        Route::resource('ras_hewan', RasHewanController::class)->except(['show','create','edit']);

        // --- MANAJEMEN PEMILIK ---
        Route::put('pemilik/{pemilik}/restore', [AdminPemilikController::class, 'restore'])->name('pemilik.restore')->withTrashed(); 
        Route::delete('pemilik/{pemilik}/forceDelete', [AdminPemilikController::class, 'forceDelete'])->name('pemilik.forceDelete')->withTrashed(); 
        Route::resource('pemilik', AdminPemilikController::class)->except(['show','create','edit']);

        // --- MANAJEMEN PET ---
        Route::get('pet', [PetController::class,'index'])->name('pet.index');
        Route::post('pet/store', [PetController::class,'store'])->name('pet.store');
        Route::put('pet/update/{pet}', [PetController::class,'update'])->name('pet.update'); 
        Route::delete('pet/delete/{pet}', [PetController::class,'destroy'])->name('pet.destroy'); 
        Route::put('pet/restore/{pet}', [PetController::class,'restore'])->name('pet.restore')->withTrashed(); 
        Route::delete('pet/forceDelete/{pet}', [PetController::class,'forceDelete'])->name('pet.forceDelete')->withTrashed(); 

        // --- MANAJEMEN KATEGORI ---
        Route::resource('kategori', KategoriController::class)->except(['show','create','edit']);
        Route::put('kategori/{kategori}/restore', [KategoriController::class, 'restore'])->name('kategori.restore')->withTrashed();
        Route::delete('kategori/{kategori}/forceDelete', [KategoriController::class, 'forceDelete'])->name('kategori.forceDelete')->withTrashed();

        // --- MANAJEMEN KATEGORI KLINIS ---
        Route::resource('kategori_klinis', KategoriKlinisController::class)->except(['show','create','edit']);
        Route::put('kategori_klinis/{kategori_klinis}/restore', [KategoriKlinisController::class, 'restore'])->name('kategori_klinis.restore')->withTrashed();
        Route::delete('kategori_klinis/{kategori_klinis}/forceDelete', [KategoriKlinisController::class, 'forceDelete'])->name('kategori_klinis.forceDelete')->withTrashed();

        // --- MANAJEMEN KODE TINDAKAN/TERAPI ---
        Route::resource('kode_tindakan_terapi', KodeTindakanTerapiController::class)->except(['show','create','edit']);
        Route::put('kode_tindakan_terapi/{kode_tindakan_terapi}/restore', [KodeTindakanTerapiController::class, 'restore'])->name('kode_tindakan_terapi.restore')->withTrashed();
        Route::delete('kode_tindakan_terapi/{kode_tindakan_terapi}/forceDelete', [KodeTindakanTerapiController::class, 'forceDelete'])->name('kode_tindakan_terapi.forceDelete')->withTrashed();
    });


/*
|--------------------------------------------------------------------------
| DOKTER AREA
|--------------------------------------------------------------------------
*/
Route::prefix('dokter')
    ->name('dokter.')
    ->middleware(['auth', 'isDokter']) 
    ->group(function() {
        // Dashboard
        Route::get('/', [DokterDashboard::class, 'index'])->name('dashboard'); // Menggunakan / saja untuk dashboard

        // 1. Data Pasien
        Route::get('/pasien', [PasienController::class, 'index'])->name('pasien.index');
        Route::get('/pasien/{pet}', [PasienController::class, 'show'])->name('pasien.show'); 

        // 2 & 3. Rekam Medis & CRUD Detail
        Route::get('/rekam-medis/antrian', [RekamMedisController::class, 'index'])->name('rekam_medis.antrian'); 
        Route::get('/rekam-medis/{temu_dokter}/catat', [RekamMedisController::class, 'catat'])->name('rekam_medis.catat');
        
        // UPDATE REKAM MEDIS UTAMA (menggunakan PUT/PATCH pada resource)
        Route::put('/rekam-medis/{rekam_medis}', [RekamMedisController::class, 'update'])->name('rekam_medis.update');
        
        // Aksi Detail Tindakan (Nested Resource)
        // CREATE DETAIL
        Route::post('/rekam-medis/{rekam_medis}/detail', [RekamMedisController::class, 'storeDetail'])->name('rekam_medis.detail.store');
        // DELETE DETAIL
        Route::delete('/rekam-medis/detail/{detail_rekam_medis}', [RekamMedisController::class, 'destroyDetail'])->name('rekam_medis.detail.destroy');

        // 4. Profil Dokter
        Route::get('/profil', [DokterProfileController::class, 'index'])->name('profil.index');
    });

/*
|--------------------------------------------------------------------------
| PERAWAT AREA
|--------------------------------------------------------------------------
*/
Route::prefix('perawat')
    ->name('perawat.')
    ->middleware(['auth','isPerawat'])
    ->group(function(){
        // Dashboard (Antrian Pasien)
        Route::get('/dashboard', [PerawatDashboard::class, 'index'])->name('dashboard');
        
        // 1. View Data Pasien
        Route::get('pasien', [PasienMedisController::class, 'index'])->name('pasien.index');
        
        // 2. CRUD Rekam Medis (Catat Tindakan)
        Route::get('rekam-medis/{temu_dokter}/catat', [PasienMedisController::class, 'showCatatMedis'])->name('rekam_medis.catat');
        // KOREKSI: Tambahkan rute POST untuk menyimpan Anamnesa/Temuan Klinis
        Route::post('rekam-medis/{temu_dokter}/update-medis', [PasienMedisController::class, 'storeOrUpdateMedis'])->name('rekam_medis.update_medis');
        
        // Rute untuk Detail Tindakan
        Route::post('rekam-medis/{rekam_medis}/detail', [PasienMedisController::class, 'storeDetail'])->name('rekam_medis.detail.store');
        Route::delete('rekam-medis/detail/{detail_rekam_medis}', [PasienMedisController::class, 'destroyDetail'])->name('rekam_medis.detail.destroy');

        // 3. View Detail Rekam Medis (Riwayat)
        Route::get('rekam-medis/{rekam_medis}', [PasienMedisController::class, 'showDetail'])->name('rekam_medis.show');
        
        // 4. View Profil Perawat
        Route::get('profil', [PerawatProfilController::class, 'index'])->name('profil.index');
    });

/*
|--------------------------------------------------------------------------
| RESEPSIONIS AREA
|--------------------------------------------------------------------------
*/
Route::prefix('resepsionis')
    ->name('resepsionis.')
    ->middleware(['auth','isResepsionis'])
    ->group(function(){ 
        
        Route::get('/dashboard', [ResepsionisDashboard::class, 'index'])->name('dashboard');
        
        // --- 1. CRUD Pet dan Pemilik (Manajemen Pasien) ---
        Route::resource('pasien', ManajemenPasienController::class);
        // Tambahan Soft Delete & Force Delete
        Route::put('pasien/{pasien}/restore', [ManajemenPasienController::class, 'restore'])->name('pasien.restore')->withTrashed(); 
        Route::delete('pasien/{pasien}/forceDelete', [ManajemenPasienController::class, 'forceDelete'])->name('pasien.forceDelete')->withTrashed(); 
        
        // --- 2. CRUD Temu Dokter (Reservasi) ---
        Route::get('reservasi', [TemuDokterController::class, 'index'])->name('reservasi.index');
        Route::post('reservasi', [TemuDokterController::class, 'store'])->name('reservasi.store');
        
        // Update Status (Contoh: W -> P)
        Route::put('reservasi/{temu_dokter}/status', [TemuDokterController::class, 'updateStatus'])->name('reservasi.update_status');
        
        // Batalkan (Update status ke C)
        Route::delete('reservasi/{temu_dokter}', [TemuDokterController::class, 'destroy'])->name('reservasi.destroy');
    });

/*
|--------------------------------------------------------------------------
| PEMILIK AREA
|--------------------------------------------------------------------------
*/
Route::prefix('pemilik')
    ->name('pemilik.')
    ->middleware(['auth','isPemilik'])
    ->group(function(){
        // Dashboard
        Route::get('/dashboard', [PemilikDashboard::class, 'index'])->name('dashboard');
        
        // 1. View Profil dan Pet
        Route::get('profil', [ProfilePetController::class, 'index'])->name('profile.index');

        // 2. View Jadwal Temu Dokter / Reservasi
        Route::get('reservasi', [ReservasiController::class, 'index'])->name('reservasi.index');
        Route::get('reservasi/{temu_dokter}', [ReservasiController::class, 'show'])->name('reservasi.show');
        
        // 3. View Rekam Medis
        Route::get('rekam-medis', [PemilikRekamMedisController::class, 'index'])->name('rekam_medis.index');
        Route::get('rekam-medis/{rekam_medis}', [PemilikRekamMedisController::class, 'show'])->name('rekam_medis.show');
    });

/*
|--------------------------------------------------------------------------
| FALLBACK ROUTE
|--------------------------------------------------------------------------
*/
Route::fallback(function(){
    return redirect('/home');
});