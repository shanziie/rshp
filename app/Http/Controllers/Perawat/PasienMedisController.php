<?php

namespace App\Http\Controllers\Perawat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pet;          // Pasien
use App\Models\Reservasi;    // Janji Temu/Antrian
use App\Models\RekamMedis;   // Rekam Medis Utama
use App\Models\DetailRekamMedis; // Detail Tindakan/Obat

class PasienMedisController extends Controller
{
    // ===========================================
    // 1. VIEW DATA PASIEN (Index & Show)
    // ===========================================

    /**
     * Menampilkan daftar semua Pasien (Hewan).
     */
    public function index()
    {
        // Ambil data pasien (Pet) beserta pemiliknya
        $patients = Pet::with('owner')->latest()->paginate(20);

        return view('perawat.pasien.index', compact('patients'));
    }

    /**
     * Menampilkan detail satu Pasien (Hewan) beserta riwayat Rekam Medis-nya.
     */
    public function show(Pet $pet)
    {
        // Muat relasi pemilik dan semua rekam medis pasien
        $pet->load(['owner', 'rekamMedis' => function($query) {
            $query->orderBy('created_at', 'desc')->with('doctor', 'reservasi');
        }]);

        return view('perawat.pasien.show', compact('pet'));
    }

    // ===========================================
    // 2. CRUD REKAM MEDIS (Catat Anamnesa Awal)
    // ===========================================

    /**
     * [CREATE/EDIT] Menampilkan form pencatatan medis awal (Anamnesa/Temuan Fisik).
     * Menerima {reservasi} ID.
     */
    public function showCatatMedis(Reservasi $reservasi)
    {
        // Muat data Pet dan Rekam Medis terkait (jika sudah ada)
        $reservasi->load('pet.owner');
        
        // Cari Rekam Medis yang terkait dengan Reservasi ini
        $rekamMedis = $reservasi->rekamMedis; 

        return view('perawat.rekam_medis.catat', compact('reservasi', 'rekamMedis'));
    }

    /**
     * [STORE/UPDATE] Menyimpan data awal medis/anamnesa.
     * Menerima {reservasi} ID.
     */
    public function storeOrUpdateMedis(Request $request, Reservasi $reservasi)
    {
        $request->validate([
            'anamnesa' => 'required|string',
            'temuan_fisik' => 'nullable|string',
            // Tambahkan validasi untuk TTV (suhu, berat, dll.) jika ada
        ]);

        // Cari atau buat Rekam Medis baru
        $rekamMedis = RekamMedis::firstOrNew(['reservasi_id' => $reservasi->idreservasi]);

        $rekamMedis->fill([
            'pet_id' => $reservasi->pet_id,
            // Perawat mengisi data awal
            'anamnesa' => $request->anamnesa,
            'temuan_fisik' => $request->temuan_fisik,
            'catatan_perawat' => Auth::id(), // ID Perawat yang mencatat
        ]);
        
        $rekamMedis->save();

        // Setelah selesai, arahkan ke halaman detail RM atau ke daftar antrian
        return redirect()->route('perawat.rekam_medis.show', $rekamMedis->idrekam_medis)
                         ->with('success', 'Catatan medis awal berhasil disimpan!');
    }
    
    // ===========================================
    // 2. Lanjutan: CRUD Detail Tindakan/Obat (Nested)
    // ===========================================

    /**
     * [STORE] Menyimpan Detail Tindakan/Obat baru ke Rekam Medis tertentu.
     */
    public function storeDetail(Request $request, RekamMedis $rekamMedis)
    {
        $request->validate([
            'kode_tindakan' => 'required|string',
            'keterangan' => 'nullable|string',
            'kuantitas' => 'required|integer|min:1',
        ]);
        
        $rekamMedis->details()->create([
            'kode_tindakan_terapi_id' => $request->kode_tindakan, // Asumsi ini adalah FK
            'keterangan' => $request->keterangan,
            'kuantitas' => $request->kuantitas,
            'pelaksana_id' => Auth::id(), // ID Perawat yang melakukan tindakan
        ]);

        return back()->with('success', 'Detail tindakan/obat berhasil ditambahkan.');
    }
    
    /**
     * [DELETE] Menghapus Detail Tindakan/Obat.
     */
    public function destroyDetail(DetailRekamMedis $detail_rekam_medis)
    {
        // Otorisasi opsional: Pastikan Perawat yang login boleh menghapus
        // $this->authorize('delete', $detail_rekam_medis);

        $detail_rekam_medis->delete();

        return back()->with('success', 'Detail tindakan/obat berhasil dihapus.');
    }

    // ===========================================
    // 3. VIEW DETAIL REKAM MEDIS (Riwayat)
    // ===========================================

    /**
     * Menampilkan detail lengkap satu Rekam Medis.
     */
    public function showDetail(RekamMedis $rekam_medis)
    {
        // Muat semua data terkait (Pasien, Dokter, Detail Tindakan)
        $rekam_medis->load('pet.owner', 'doctor', 'details.pelaksana', 'details.kodeTindakan');

        return view('perawat.rekam_medis.show', compact('rekam_medis'));
    }

    // Note: showDetail di sini adalah nama yang lebih baik daripada show
}