<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pet;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Ambil data detail pemilik berdasarkan user yang login
        // Pastikan model User punya relasi 'pemilik' (hasOne)
        $detailPemilik = $user->pemilik; 

        $myPets = [];
        if($detailPemilik) {
            // Ambil hewan milik user ini saja
            $myPets = Pet::with('ras')
                         ->where('idpemilik', $detailPemilik->idpemilik)
                         ->get();
        }

        return view('pemilik.dashboard', compact('myPets'));
    }
}