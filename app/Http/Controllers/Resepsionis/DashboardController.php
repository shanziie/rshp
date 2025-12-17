<?php

namespace App\Http\Controllers\Resepsionis;

use App\Http\Controllers\Controller;
use App\Models\Pemilik;
use App\Models\TemuDokter;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPemilik = Pemilik::count(); 

        $antrianHariIni = TemuDokter::whereIn('status', ['W', 'P'])
            ->whereDate('waktu_daftar', today())
            ->count();
            
        $antrianAktif = TemuDokter::whereIn('status', ['W', 'P'])
            ->with(['pet.pemilik.user', 'dokterRoleUser.user'])
            ->orderBy('no_urut', 'asc')
            ->limit(5)
            ->get();
            
        return view('resepsionis.dashboard', compact('totalPemilik', 'antrianHariIni', 'antrianAktif'));
    }
}