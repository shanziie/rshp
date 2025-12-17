<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RekamMedis;
use App\Models\DetailRekamMedis;
use App\Models\KodeTindakanTerapi;
use App\Models\RoleUser; // Panggil model ini
use Illuminate\Support\Facades\Auth;

class RekamMedisController extends Controller
{
    public function index()
    {
        // 1. Cari ID 'role_user' milik user yang sedang login (sebagai Dokter)
        // Kita cari di tabel role_user dimana iduser = Auth::id() DAN idrole = 2 (Dokter)
        $dokterRole = RoleUser::where('iduser', Auth::id())
                        ->whereHas('role', function($q){
                            $q->where('nama_role', 'Dokter'); // Atau pakai idrole = 2
                        })->first();

        if (!$dokterRole) {
            abort(403, 'Anda tidak terdaftar sebagai Dokter di sistem.');
        }

        // 2. Ambil Rekam Medis berdasarkan 'dokter_pemeriksa' (idrole_user)
        $rekamMedis = RekamMedis::with(['temuDokter.pet.pemilik.user', 'temuDokter.pet.ras'])
                        ->where('dokter_pemeriksa', $dokterRole->idrole_user) 
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('dokter.rekam_medis.index', compact('rekamMedis'));
    }

    public function show($id)
    {
        // Pastikan load relasi yang lengkap buat view detail
        $rm = RekamMedis::with([
            'details.tindakan', 
            'temuDokter.pet.pemilik.user', // Ambil nama pemilik dari tabel user via pemilik
            'temuDokter.pet.ras'
        ])->findOrFail($id);
        
        $listTindakan = KodeTindakanTerapi::all(); 

        return view('dokter.rekam_medis.show', compact('rm', 'listTindakan'));
    }

    // ... function storeDetail dan destroyDetail SAMA seperti sebelumnya ...
    public function storeDetail(Request $request, $id)
    {
        $request->validate([
            'idkode_tindakan_terapi' => 'required',
            'detail' => 'nullable|string'
        ]);
        DetailRekamMedis::create([
            'idrekam_medis' => $id,
            'idkode_tindakan_terapi' => $request->idkode_tindakan_terapi,
            'detail' => $request->detail
        ]);
        return back()->with('success', 'Berhasil ditambahkan.');
    }

    public function destroyDetail($id)
    {
        DetailRekamMedis::findOrFail($id)->delete();
        return back()->with('success', 'Dihapus.');
    }
}