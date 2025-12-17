<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pet;

class PasienController extends Controller
{
    public function index()
    {
        // Ambil semua data Pet yang belum dihapus (Soft Delete)
        // Kita Eager Load relasi biar query-nya cepat & hemat
        $pasien = Pet::with([
            'pemilik.user',      // Ambil data pemilik & nama user-nya
            'ras.jenisHewan'     // Ambil data ras & jenis hewannya
        ])
        ->orderBy('created_at', 'desc') // Urutkan dari yang terbaru
        ->get();

        return view('dokter.pasien.index', compact('pasien'));
    }
}