<?php

namespace App\Http\Controllers\Perawat;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\TemuDokter;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Antrian aktif hari ini (Waiting / Process)
        $antrianAktif = TemuDokter::whereDate('waktu_daftar', Carbon::today())
            ->whereIn('status', ['W', 'P'])
            ->with([
                'pet.pemilik.user'
            ])
            ->orderBy('no_urut')
            ->get();

        return view('perawat.dashboard', [
            'user' => $user,
            'pasienRawatInap' => 0, // belum ada tabel rawat inap
            'jumlahPasienAktif' => $antrianAktif->count(),
            'antrianAktif' => $antrianAktif,
        ]);
    }
}
