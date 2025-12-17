<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Reservasi;    // Mengacu ke tabel temu_dokter
use App\Models\RekamMedis;   
use App\Models\Pet;          
use App\Models\Pemilik;   
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $doctor = Auth::user(); 
        // ID User Dokter yang sedang login
        $doctorId = $doctor->iduser; 

        // 1. Dapatkan ID role_user AKTIF dokter yang sedang login
        // Ambil relasi roles() dari Model User, filter berdasarkan nama role 'Dokter'
        $roleUserDokter = $doctor->roles() // Method roles() sudah ada di Model User
                                 ->where('nama_role', 'Dokter') 
                                 ->first(); 
        
        // Ambil nilai idrole_user dari pivot table
        $idRoleUser = $roleUserDokter ? $roleUserDokter->pivot->idrole_user : null;
        
        // --- Pengecekan Keamanan (PENTING) ---
        if (!$idRoleUser) {
             // Jika User login tidak memiliki role Dokter yang aktif
             return redirect('/home')->with('error', 'Akses ditolak: ID Role Dokter tidak ditemukan.');
        }
        
        // --- STATISTIK ---
        
        // 1. RESERVASI HARI INI (Menggunakan kolom yang benar: idrole_user dan waktu_daftar)
        // KOREKSI BARIS BERMASALAH SEBELUMNYA
        $reservasiHariIni = Reservasi::where('idrole_user', $idRoleUser) // FK di temu_dokter
                                     ->whereDate('waktu_daftar', Carbon::today()) // Kolom tanggal/waktu di temu_dokter
                                     ->count();

        // 2. TOTAL PASIEN HEWAN
        $petCount = Pet::count();

        // 3. TOTAL KONSULTASI/TINDAKAN (Asumsi kolom dokter_pemeriksa di rekam_medis menyimpan idrole_user)
        $konsultasi = RekamMedis::where('dokter_pemeriksa', $idRoleUser)->count();
        
        // 4. TOTAL PEMILIK
        $pemilikCount = Pemilik::count(); 

        // --- DATA TABEL ANTRIAN ---
        
        // Mengambil 5 antrian untuk dokter ini yang statusnya 'W' atau 'P'
        $antrian = Reservasi::with(['pet.owner', 'roleUser.user'])
                             ->where('idrole_user', $idRoleUser) 
                             ->whereDate('waktu_daftar', Carbon::today())
                             ->whereIn('status', ['W', 'P']) 
                             ->orderBy('waktu_daftar', 'asc')
                             ->limit(5)
                             ->get();
        
        // Variabel yang dikirim ke view disesuaikan dengan yang digunakan di blade `dokter.dashboard`
        return view('dokter.dashboard', [
            'doctor' => $doctor,
            'pasienHariIni' => $reservasiHariIni,
            'petCount' => $petCount,
            'konsultasi' => $konsultasi,
            'pemilikCount' => $pemilikCount,
            'pasien' => $antrian,
        ]);
    }
}