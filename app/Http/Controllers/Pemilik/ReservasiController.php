<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pemilik;
use App\Models\TemuDokter;

class ReservasiController extends Controller
{
    /**
     * Menampilkan semua janji temu (aktif dan riwayat) milik pemilik.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $pemilik = $user->pemilik; // Asumsi relasi user->pemilik sudah ada

        if (!$pemilik) {
            return redirect()->route('pemilik.profile.index')->with('error', 'Lengkapi data profil Anda terlebih dahulu.');
        }

        $filter = $request->get('filter', 'aktif'); // 'aktif' atau 'riwayat'

        $query = TemuDokter::whereHas('pet', function ($q) use ($pemilik) {
            $q->where('idpemilik', $pemilik->idpemilik);
        })->with(['pet.ras.jenisHewan', 'rekamMedis']);

        if ($filter == 'aktif') {
            // Status aktif: Menunggu (W) atau Diproses (P)
            $query->whereIn('status', ['W', 'P'])->orderBy('waktu_daftar', 'asc');
        } else {
            // Status riwayat: Selesai (S) atau Dibatalkan (C)
            $query->whereIn('status', ['S', 'C'])->orderBy('waktu_daftar', 'desc');
        }

        $list = $query->paginate(10);

        return view('pemilik.reservasi.index', compact('list', 'filter'));
    }

    /**
     * Menampilkan detail satu sesi temu dokter (Opsional).
     */
    public function show(TemuDokter $reservasi)
    {
        // Pastikan reservasi ini milik pemilik yang sedang login
        if ($reservasi->pet->idpemilik !== Auth::user()->pemilik->idpemilik) {
            abort(403, 'Akses ditolak.');
        }
        
        $reservasi->load(['pet.ras.jenisHewan', 'rekamMedis.dokterPemeriksa.user']);

        return view('pemilik.reservasi.show', compact('reservasi'));
    }
}