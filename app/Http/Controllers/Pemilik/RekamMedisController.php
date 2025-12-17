<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\RekamMedis;
use Illuminate\Support\Facades\Auth;

class RekamMedisController extends Controller
{
    /**
     * Menampilkan semua riwayat rekam medis dari semua Pet yang dimiliki.
     */
    public function index()
    {
        $user = Auth::user();
        $pemilik = $user->pemilik;

        // Ambil semua Rekam Medis yang terkait dengan Pet milik Pemilik ini
        $riwayat_medis = RekamMedis::whereHas('temuDokter.pet', function ($q) use ($pemilik) {
            $q->where('idpemilik', $pemilik->idpemilik);
        })->with(['temuDokter.pet.ras.jenisHewan', 'detail.kodeTindakanTerapi'])
          ->orderBy('created_at', 'desc')
          ->paginate(15);
        
        // 
        // Ilustrasi hubungan antara pemilik hingga detail rekam medis.

        return view('pemilik.rekam_medis.index', compact('riwayat_medis'));
    }

    /**
     * Menampilkan detail lengkap satu Rekam Medis.
     */
    public function show(RekamMedis $rekam_medis)
    {
        // Pastikan Rekam Medis ini milik pemilik yang sedang login
        if ($rekam_medis->temuDokter->pet->idpemilik !== Auth::user()->pemilik->idpemilik) {
            abort(403, 'Akses ditolak.');
        }

        $rekam_medis->load([
            'temuDokter.pet.ras.jenisHewan', 
            'detail.kodeTindakanTerapi', 
            'dokterPemeriksa.user'
        ]);

        return view('pemilik.rekam_medis.show', compact('rekam_medis'));
    }
}